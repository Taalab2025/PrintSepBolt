<?php

require_once APP_ROOT . 
'/src/Core/Model.php';

class Quote extends Model {
    protected $table = 'quotes';

    public function __construct() {
        parent::__construct();
        $this->setTable($this->table);
    }

    // Get all quotes with optional filtering, pagination, and sorting
    public function getQuotes($filters = [], $limit = 0, $offset = 0, $orderBy = 'created_at', $orderDirection = 'DESC') {
        $sql = 'SELECT * FROM ' . $this->table;
        $whereClauses = [];
        $bindParams = [];

        foreach ($filters as $key => $value) {
            if (strpos($key, '_like') !== false) {
                $actualKey = str_replace('_like', '', $key);
                $whereClauses[] = $actualKey . ' LIKE :' . $actualKey;
                $bindParams[':' . $actualKey] = '%' . $value . '%';
            } else {
                $whereClauses[] = $key . ' = :' . $key;
                $bindParams[':' . $key] = $value;
            }
        }

        if (!empty($whereClauses)) {
            $sql .= ' WHERE ' . implode(' AND ', $whereClauses);
        }

        $sql .= ' ORDER BY ' . $orderBy . ' ' . $orderDirection;

        if ($limit > 0) {
            $sql .= ' LIMIT :limit OFFSET :offset';
            $bindParams[':limit'] = $limit;
            $bindParams[':offset'] = $offset;
        }

        $this->db->query($sql);
        foreach ($bindParams as $param => $val) {
            $this->db->bind($param, $val);
        }
        return $this->db->resultSet();
    }

    // Validate quote data
    public function validate($data, $isUpdate = false) {
        $errors = [];

        if (empty($data['user_id'])) {
            $errors['user_id'] = 'User ID is required.';
        }
        if (empty($data['product_id'])) {
            $errors['product_id'] = 'Product ID is required.';
        }
        if (empty($data['quantity']) || !is_numeric($data['quantity']) || $data['quantity'] <= 0) {
            $errors['quantity'] = 'Quantity must be a positive number.';
        }
        if (empty($data['status'])) {
            $errors['status'] = 'Status is required.';
        }
        // Add more validation rules as needed for other fields

        return $errors;
    }

    // Example relationship: Get user associated with the quote
    public function getUser($quoteId) {
        $this->db->query('SELECT u.* FROM users u JOIN quotes q ON u.id = q.user_id WHERE q.id = :quote_id');
        $this->db->bind(':quote_id', $quoteId, PDO::PARAM_INT);
        return $this->db->single();
    }

    // Example relationship: Get product associated with the quote
    public function getProduct($quoteId) {
        $this->db->query('SELECT p.* FROM products p JOIN quotes q ON p.id = q.product_id WHERE q.id = :quote_id');
        $this->db->bind(':quote_id', $quoteId, PDO::PARAM_INT);
        return $this->db->single();
    }
}
