<?php

require_once 'config/Database.php';

class Order {
    private $conn;
    private $table_name = "orders";

    public $order_id;
    public $user_id;
    public $order_date;
    public $total_amount;
    public $shipping_address;
    public $billing_address;
    public $current_status_id;
    public $payment_method;
    public $notes;

    public function __construct($db) {
        $this->conn = $db;
    }

    // Create Order
    public function create() {
        $query = "INSERT INTO " . $this->table_name . "
                  SET
                    user_id = :user_id,
                    total_amount = :total_amount,
                    shipping_address = :shipping_address,
                    billing_address = :billing_address,
                    current_status_id = :current_status_id,
                    payment_method = :payment_method,
                    notes = :notes";

        $stmt = $this->conn->prepare($query);

        // Sanitize input
        $this->user_id = htmlspecialchars(strip_tags($this->user_id));
        $this->total_amount = htmlspecialchars(strip_tags($this->total_amount));
        $this->shipping_address = htmlspecialchars(strip_tags($this->shipping_address));
        $this->billing_address = htmlspecialchars(strip_tags($this->billing_address));
        $this->current_status_id = htmlspecialchars(strip_tags($this->current_status_id));
        $this->payment_method = htmlspecialchars(strip_tags($this->payment_method));
        $this->notes = htmlspecialchars(strip_tags($this->notes));

        // Bind values
        $stmt->bindParam(":user_id", $this->user_id);
        $stmt->bindParam(":total_amount", $this->total_amount);
        $stmt->bindParam(":shipping_address", $this->shipping_address);
        $stmt->bindParam(":billing_address", $this->billing_address);
        $stmt->bindParam(":current_status_id", $this->current_status_id);
        $stmt->bindParam(":payment_method", $this->payment_method);
        $stmt->bindParam(":notes", $this->notes);

        if ($stmt->execute()) {
            $this->order_id = $this->conn->lastInsertId();
            return true;
        }
        return false;
    }

    // Read Orders
    public function read() {
        $query = "SELECT
                    o.order_id, o.user_id, o.order_date, o.total_amount, o.shipping_address, o.billing_address, o.payment_method, o.notes,
                    os.status_name as current_status
                  FROM
                    " . $this->table_name . " o
                    LEFT JOIN
                        order_statuses os ON o.current_status_id = os.status_id
                  ORDER BY
                    o.order_date DESC";

        $stmt = $this->conn->prepare($query);
        $stmt->execute();

        return $stmt;
    }

    // Read Single Order
    public function readOne() {
        $query = "SELECT
                    o.order_id, o.user_id, o.order_date, o.total_amount, o.shipping_address, o.billing_address, o.payment_method, o.notes,
                    os.status_name as current_status
                  FROM
                    " . $this->table_name . " o
                    LEFT JOIN
                        order_statuses os ON o.current_status_id = os.status_id
                  WHERE
                    o.order_id = ?
                  LIMIT
                    0,1";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->order_id);
        $stmt->execute();

        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($row) {
            $this->user_id = $row['user_id'];
            $this->order_date = $row['order_date'];
            $this->total_amount = $row['total_amount'];
            $this->shipping_address = $row['shipping_address'];
            $this->billing_address = $row['billing_address'];
            $this->current_status_id = $row['current_status']; // This will be status_name, not ID
            $this->payment_method = $row['payment_method'];
            $this->notes = $row['notes'];
            return true;
        }
        return false;
    }

    // Update Order
    public function update() {
        $query = "UPDATE
                    " . $this->table_name . "
                  SET
                    user_id = :user_id,
                    total_amount = :total_amount,
                    shipping_address = :shipping_address,
                    billing_address = :billing_address,
                    current_status_id = :current_status_id,
                    payment_method = :payment_method,
                    notes = :notes
                  WHERE
                    order_id = :order_id";

        $stmt = $this->conn->prepare($query);

        // Sanitize input
        $this->user_id = htmlspecialchars(strip_tags($this->user_id));
        $this->total_amount = htmlspecialchars(strip_tags($this->total_amount));
        $this->shipping_address = htmlspecialchars(strip_tags($this->shipping_address));
        $this->billing_address = htmlspecialchars(strip_tags($this->billing_address));
        $this->current_status_id = htmlspecialchars(strip_tags($this->current_status_id));
        $this->payment_method = htmlspecialchars(strip_tags($this->payment_method));
        $this->notes = htmlspecialchars(strip_tags($this->notes));
        $this->order_id = htmlspecialchars(strip_tags($this->order_id));

        // Bind values
        $stmt->bindParam(":user_id", $this->user_id);
        $stmt->bindParam(":total_amount", $this->total_amount);
        $stmt->bindParam(":shipping_address", $this->shipping_address);
        $stmt->bindParam(":billing_address", $this->billing_address);
        $stmt->bindParam(":current_status_id", $this->current_status_id);
        $stmt->bindParam(":payment_method", $this->payment_method);
        $stmt->bindParam(":notes", $this->notes);
        $stmt->bindParam(":order_id", $this->order_id);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    // Delete Order
    public function delete() {
        $query = "DELETE FROM " . $this->table_name . " WHERE order_id = :order_id";

        $stmt = $this->conn->prepare($query);

        $this->order_id = htmlspecialchars(strip_tags($this->order_id));

        $stmt->bindParam(":order_id", $this->order_id);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    // Search Orders
    public function search($keywords) {
        $query = "SELECT
                    o.order_id, o.user_id, o.order_date, o.total_amount, o.shipping_address, o.billing_address, o.payment_method, o.notes,
                    os.status_name as current_status
                  FROM
                    " . $this->table_name . " o
                    LEFT JOIN
                        order_statuses os ON o.current_status_id = os.status_id
                  WHERE
                    o.shipping_address LIKE ? OR o.billing_address LIKE ? OR os.status_name LIKE ?
                  ORDER BY
                    o.order_date DESC";

        $stmt = $this->conn->prepare($query);

        $keywords = htmlspecialchars(strip_tags($keywords));
        $keywords = "%{$keywords}%";

        $stmt->bindParam(1, $keywords);
        $stmt->bindParam(2, $keywords);
        $stmt->bindParam(3, $keywords);

        $stmt->execute();
        return $stmt;
    }

    // Pagination
    public function readPaging($from_record_num, $records_per_page) {
        $query = "SELECT
                    o.order_id, o.user_id, o.order_date, o.total_amount, o.shipping_address, o.billing_address, o.payment_method, o.notes,
                    os.status_name as current_status
                  FROM
                    " . $this->table_name . " o
                    LEFT JOIN
                        order_statuses os ON o.current_status_id = os.status_id
                  ORDER BY o.order_date DESC
                  LIMIT ?, ?";

        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(1, $from_record_num, PDO::PARAM_INT);
        $stmt->bindParam(2, $records_per_page, PDO::PARAM_INT);

        $stmt->execute();
        return $stmt;
    }

    // Count total orders
    public function count() {
        $query = "SELECT COUNT(*) as total_rows FROM " . $this->table_name;
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row['total_rows'];
    }
}

class OrderItem {
    private $conn;
    private $table_name = "order_items";

    public $order_item_id;
    public $order_id;
    public $product_id;
    public $quantity;
    public $price;
    public $subtotal;

    public function __construct($db) {
        $this->conn = $db;
    }

    // Create Order Item
    public function create() {
        $query = "INSERT INTO " . $this->table_name . "
                  SET
                    order_id = :order_id,
                    product_id = :product_id,
                    quantity = :quantity,
                    price = :price,
                    subtotal = :subtotal";

        $stmt = $this->conn->prepare($query);

        // Sanitize input
        $this->order_id = htmlspecialchars(strip_tags($this->order_id));
        $this->product_id = htmlspecialchars(strip_tags($this->product_id));
        $this->quantity = htmlspecialchars(strip_tags($this->quantity));
        $this->price = htmlspecialchars(strip_tags($this->price));
        $this->subtotal = htmlspecialchars(strip_tags($this->subtotal));

        // Bind values
        $stmt->bindParam(":order_id", $this->order_id);
        $stmt->bindParam(":product_id", $this->product_id);
        $stmt->bindParam(":quantity", $this->quantity);
        $stmt->bindParam(":price", $this->price);
        $stmt->bindParam(":subtotal", $this->subtotal);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    // Read Order Items by Order ID
    public function readByOrderId() {
        $query = "SELECT
                    oi.order_item_id, oi.product_id, oi.quantity, oi.price, oi.subtotal,
                    p.name as product_name
                  FROM
                    " . $this->table_name . " oi
                    LEFT JOIN
                        products p ON oi.product_id = p.product_id
                  WHERE
                    oi.order_id = ?";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->order_id);
        $stmt->execute();

        return $stmt;
    }

    // Update Order Item
    public function update() {
        $query = "UPDATE
                    " . $this->table_name . "
                  SET
                    product_id = :product_id,
                    quantity = :quantity,
                    price = :price,
                    subtotal = :subtotal
                  WHERE
                    order_item_id = :order_item_id";

        $stmt = $this->conn->prepare($query);

        // Sanitize input
        $this->product_id = htmlspecialchars(strip_tags($this->product_id));
        $this->quantity = htmlspecialchars(strip_tags($this->quantity));
        $this->price = htmlspecialchars(strip_tags($this->price));
        $this->subtotal = htmlspecialchars(strip_tags($this->subtotal));
        $this->order_item_id = htmlspecialchars(strip_tags($this->order_item_id));

        // Bind values
        $stmt->bindParam(":product_id", $this->product_id);
        $stmt->bindParam(":quantity", $this->quantity);
        $stmt->bindParam(":price", $this->price);
        $stmt->bindParam(":subtotal", $this->subtotal);
        $stmt->bindParam(":order_item_id", $this->order_item_id);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    // Delete Order Item
    public function delete() {
        $query = "DELETE FROM " . $this->table_name . " WHERE order_item_id = :order_item_id";

        $stmt = $this->conn->prepare($query);

        $this->order_item_id = htmlspecialchars(strip_tags($this->order_item_id));

        $stmt->bindParam(":order_item_id", $this->order_item_id);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }
}

class OrderStatus {
    private $conn;
    private $table_name = "order_statuses";

    public $status_id;
    public $status_name;
    public $description;

    public function __construct($db) {
        $this->conn = $db;
    }

    // Create Order Status
    public function create() {
        $query = "INSERT INTO " . $this->table_name . "
                  SET
                    status_name = :status_name,
                    description = :description";

        $stmt = $this->conn->prepare($query);

        // Sanitize input
        $this->status_name = htmlspecialchars(strip_tags($this->status_name));
        $this->description = htmlspecialchars(strip_tags($this->description));

        // Bind values
        $stmt->bindParam(":status_name", $this->status_name);
        $stmt->bindParam(":description", $this->description);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    // Read Order Statuses
    public function read() {
        $query = "SELECT status_id, status_name, description FROM " . $this->table_name . " ORDER BY status_name";

        $stmt = $this->conn->prepare($query);
        $stmt->execute();

        return $stmt;
    }

    // Read Single Order Status
    public function readOne() {
        $query = "SELECT status_id, status_name, description FROM " . $this->table_name . " WHERE status_id = ? LIMIT 0,1";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->status_id);
        $stmt->execute();

        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($row) {
            $this->status_name = $row['status_name'];
            $this->description = $row['description'];
            return true;
        }
        return false;
    }

    // Update Order Status
    public function update() {
        $query = "UPDATE
                    " . $this->table_name . "
                  SET
                    status_name = :status_name,
                    description = :description
                  WHERE
                    status_id = :status_id";

        $stmt = $this->conn->prepare($query);

        // Sanitize input
        $this->status_name = htmlspecialchars(strip_tags($this->status_name));
        $this->description = htmlspecialchars(strip_tags($this->description));
        $this->status_id = htmlspecialchars(strip_tags($this->status_id));

        // Bind values
        $stmt->bindParam(":status_name", $this->status_name);
        $stmt->bindParam(":description", $this->description);
        $stmt->bindParam(":status_id", $this->status_id);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    // Delete Order Status
    public function delete() {
        $query = "DELETE FROM " . $this->table_name . " WHERE status_id = :status_id";

        $stmt = $this->conn->prepare($query);

        $this->status_id = htmlspecialchars(strip_tags($this->status_id));

        $stmt->bindParam(":status_id", $this->status_id);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }
}

class OrderStatusHistory {
    private $conn;
    private $table_name = "order_status_history";

    public $history_id;
    public $order_id;
    public $status_id;
    public $change_date;
    public $changed_by;

    public function __construct($db) {
        $this->conn = $db;
    }

    // Create Order Status History entry
    public function create() {
        $query = "INSERT INTO " . $this->table_name . "
                  SET
                    order_id = :order_id,
                    status_id = :status_id,
                    changed_by = :changed_by";

        $stmt = $this->conn->prepare($query);

        // Sanitize input
        $this->order_id = htmlspecialchars(strip_tags($this->order_id));
        $this->status_id = htmlspecialchars(strip_tags($this->status_id));
        $this->changed_by = htmlspecialchars(strip_tags($this->changed_by));

        // Bind values
        $stmt->bindParam(":order_id", $this->order_id);
        $stmt->bindParam(":status_id", $this->status_id);
        $stmt->bindParam(":changed_by", $this->changed_by);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    // Read Order Status History by Order ID
    public function readByOrderId() {
        $query = "SELECT
                    osh.history_id, osh.order_id, osh.change_date, osh.changed_by,
                    os.status_name as status_name,
                    u.username as changed_by_username
                  FROM
                    " . $this->table_name . " osh
                    LEFT JOIN
                        order_statuses os ON osh.status_id = os.status_id
                    LEFT JOIN
                        users u ON osh.changed_by = u.user_id
                  WHERE
                    osh.order_id = ?
                  ORDER BY
                    osh.change_date DESC";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->order_id);
        $stmt->execute();

        return $stmt;
    }

    // Delete Order Status History entry
    public function delete() {
        $query = "DELETE FROM " . $this->table_name . " WHERE history_id = :history_id";

        $stmt = $this->conn->prepare($query);

        $this->history_id = htmlspecialchars(strip_tags($this->history_id));

        $stmt->bindParam(":history_id", $this->history_id);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }
}

class Payment {
    private $conn;
    private $table_name = "payments";

    public $payment_id;
    public $order_id;
    public $transaction_id;
    public $amount;
    public $currency;
    public $payment_date;
    public $payment_status;
    public $gateway_response;

    public function __construct($db) {
        $this->conn = $db;
    }

    // Create Payment
    public function create() {
        $query = "INSERT INTO " . $this->table_name . "
                  SET
                    order_id = :order_id,
                    transaction_id = :transaction_id,
                    amount = :amount,
                    currency = :currency,
                    payment_status = :payment_status,
                    gateway_response = :gateway_response";

        $stmt = $this->conn->prepare($query);

        // Sanitize input
        $this->order_id = htmlspecialchars(strip_tags($this->order_id));
        $this->transaction_id = htmlspecialchars(strip_tags($this->transaction_id));
        $this->amount = htmlspecialchars(strip_tags($this->amount));
        $this->currency = htmlspecialchars(strip_tags($this->currency));
        $this->payment_status = htmlspecialchars(strip_tags($this->payment_status));
        $this->gateway_response = htmlspecialchars(strip_tags($this->gateway_response));

        // Bind values
        $stmt->bindParam(":order_id", $this->order_id);
        $stmt->bindParam(":transaction_id", $this->transaction_id);
        $stmt->bindParam(":amount", $this->amount);
        $stmt->bindParam(":currency", $this->currency);
        $stmt->bindParam(":payment_status", $this->payment_status);
        $stmt->bindParam(":gateway_response", $this->gateway_response);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    // Read Payments by Order ID
    public function readByOrderId() {
        $query = "SELECT
                    payment_id, order_id, transaction_id, amount, currency, payment_date, payment_status, gateway_response
                  FROM
                    " . $this->table_name . "
                  WHERE
                    order_id = ?
                  ORDER BY
                    payment_date DESC";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->order_id);
        $stmt->execute();

        return $stmt;
    }

    // Read Single Payment
    public function readOne() {
        $query = "SELECT
                    payment_id, order_id, transaction_id, amount, currency, payment_date, payment_status, gateway_response
                  FROM
                    " . $this->table_name . "
                  WHERE
                    payment_id = ?
                  LIMIT
                    0,1";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->payment_id);
        $stmt->execute();

        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($row) {
            $this->order_id = $row['order_id'];
            $this->transaction_id = $row['transaction_id'];
            $this->amount = $row['amount'];
            $this->currency = $row['currency'];
            $this->payment_date = $row['payment_date'];
            $this->payment_status = $row['payment_status'];
            $this->gateway_response = $row['gateway_response'];
            return true;
        }
        return false;
    }

    // Update Payment
    public function update() {
        $query = "UPDATE
                    " . $this->table_name . "
                  SET
                    transaction_id = :transaction_id,
                    amount = :amount,
                    currency = :currency,
                    payment_status = :payment_status,
                    gateway_response = :gateway_response
                  WHERE
                    payment_id = :payment_id";

        $stmt = $this->conn->prepare($query);

        // Sanitize input
        $this->transaction_id = htmlspecialchars(strip_tags($this->transaction_id));
        $this->amount = htmlspecialchars(strip_tags($this->amount));
        $this->currency = htmlspecialchars(strip_tags($this->currency));
        $this->payment_status = htmlspecialchars(strip_tags($this->payment_status));
        $this->gateway_response = htmlspecialchars(strip_tags($this->gateway_response));
        $this->payment_id = htmlspecialchars(strip_tags($this->payment_id));

        // Bind values
        $stmt->bindParam(":transaction_id", $this->transaction_id);
        $stmt->bindParam(":amount", $this->amount);
        $stmt->bindParam(":currency", $this->currency);
        $stmt->bindParam(":payment_status", $this->payment_status);
        $stmt->bindParam(":gateway_response", $this->gateway_response);
        $stmt->bindParam(":payment_id", $this->payment_id);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    // Delete Payment
    public function delete() {
        $query = "DELETE FROM " . $this->table_name . " WHERE payment_id = :payment_id";

        $stmt = $this->conn->prepare($query);

        $this->payment_id = htmlspecialchars(strip_tags($this->payment_id));

        $stmt->bindParam(":payment_id", $this->payment_id);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }
}

?>