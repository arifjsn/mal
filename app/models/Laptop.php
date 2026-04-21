<?php
namespace Models;

class Laptop extends Model {
    protected $table = 'laptops';

    public function client() {
        $db = \Database::getInstance();
        $laptop = $this->find($this->primaryKey);
        return $db->fetch("SELECT * FROM clients WHERE id = ?", [$laptop['client_id'] ?? 0]);
    }

    public function brand() {
        $db = \Database::getInstance();
        $laptop = $this->find($this->primaryKey);
        return $db->fetch("SELECT * FROM brands WHERE id = ?", [$laptop['brand_id'] ?? 0]);
    }

    public function model() {
        $db = \Database::getInstance();
        $laptop = $this->find($this->primaryKey);
        return $db->fetch("SELECT * FROM models WHERE id = ?", [$laptop['model_id'] ?? 0]);
    }

    public function officeType() {
        $db = \Database::getInstance();
        $laptop = $this->find($this->primaryKey);
        return $db->fetch("SELECT * FROM office_types WHERE id = ?", [$laptop['office_type_id'] ?? 0]);
    }

    public function technician() {
        $db = \Database::getInstance();
        $laptop = $this->find($this->primaryKey);
        return $db->fetch("SELECT * FROM technicians WHERE id = ?", [$laptop['technician_id'] ?? 0]);
    }

    public function getAllWithRelations() {
        $db = \Database::getInstance();
        return $db->fetchAll("
            SELECT l.*, 
                   c.name as client_name,
                   b.name as brand_name,
                   m.name as model_name,
                   o.name as office_type_name,
                   t.name as technician_name
            FROM {$this->table} l
            LEFT JOIN clients c ON l.client_id = c.id
            LEFT JOIN brands b ON l.brand_id = b.id
            LEFT JOIN models m ON l.model_id = m.id
            LEFT JOIN office_types o ON l.office_type_id = o.id
            LEFT JOIN technicians t ON l.technician_id = t.id
            ORDER BY l.created_at DESC
        ");
    }

    public function getByClient($clientId) {
        $db = \Database::getInstance();
        return $db->fetchAll("
            SELECT l.*,
                   b.name as brand_name,
                   m.name as model_name,
                   o.name as office_type_name,
                   t.name as technician_name
            FROM {$this->table} l
            LEFT JOIN brands b ON l.brand_id = b.id
            LEFT JOIN models m ON l.model_id = m.id
            LEFT JOIN office_types o ON l.office_type_id = o.id
            LEFT JOIN technicians t ON l.technician_id = t.id
            WHERE l.client_id = ?
            ORDER BY l.created_at DESC
        ", [$clientId]);
    }

    /**
     * Get monthly laptop data for chart
     * @param int $clientId Client ID
     * @param int $months Number of months to get
     * @return array Monthly data [month => count]
     */
    public function getMonthlyData($clientId, $months = 12) {
        $db = \Database::getInstance();
        $result = $db->fetchAll("
            SELECT 
                DATE_FORMAT(input_date, '%Y-%m') as month,
                COUNT(*) as count
            FROM {$this->table}
            WHERE client_id = ?
            GROUP BY month
            ORDER BY month DESC
            LIMIT ?
        ", [$clientId, $months]);

        // Format data for chart
        $data = [];
        foreach (array_reverse($result) as $row) {
            $data[$row['month']] = (int)$row['count'];
        }
        return $data;
    }

    /**
     * Server-side processing for DataTables
     * @param array $request DataTables request parameters
     * @return array DataTables response
     */
    public function getForDataTable($request = []) {
        $db = \Database::getInstance();
        
        // Get parameters
        $draw = isset($request['draw']) ? intval($request['draw']) : 1;
        $start = isset($request['start']) ? intval($request['start']) : 0;
        $length = isset($request['length']) ? intval($request['length']) : 10;
        $order = isset($request['order'][0]) ? $request['order'][0] : ['column' => 0, 'dir' => 'desc'];
        $search = isset($request['search']['value']) ? $request['search']['value'] : '';
        
        // Columns mapping
        $columns = [
            0 => 'l.created_at',
            1 => 'l.input_date',
            2 => 'c.name',
            3 => 'b.name',
            4 => 'm.name',
            5 => 'l.serial_number',
            6 => 'l.windows_license_type',
            7 => 'o.name',
            8 => 't.name'
        ];
        
        // Build WHERE clause
        $where = [];
        $params = [];
        
        // Search filter
        if (!empty($search)) {
            $searchWhere = [];
            $searchTerms = ['c.name', 'b.name', 'm.name', 'l.serial_number', 't.name'];
            foreach ($searchTerms as $column) {
                $searchWhere[] = "$column LIKE ?";
                $params[] = "%$search%";
            }
            $where[] = '(' . implode(' OR ', $searchWhere) . ')';
        }
        
        // Date filter
        if (isset($request['input_date']) && !empty($request['input_date'])) {
            $where[] = 'l.input_date = ?';
            $params[] = $request['input_date'];
        }
        
        // Client filter
        if (isset($request['client_id']) && !empty($request['client_id'])) {
            $where[] = 'l.client_id = ?';
            $params[] = $request['client_id'];
        }
        
        // Brand filter
        if (isset($request['merk']) && !empty($request['merk'])) {
            $where[] = 'b.id = ?';
            $params[] = $request['merk'];
        }
        
        // Technician filter
        if (isset($request['teknisi']) && !empty($request['teknisi'])) {
            $where[] = 't.id = ?';
            $params[] = $request['teknisi'];
        }
        
        $whereClause = !empty($where) ? 'WHERE ' . implode(' AND ', $where) : '';
        
        // Get total count (cached)
        $totalQuery = "SELECT COUNT(*) as count FROM {$this->table} l";
        $totalResult = $db->fetch($totalQuery);
        $totalRecords = $totalResult['count'];
        
        // Get filtered count (only if filtering)
        if (!empty($whereClause)) {
            $filteredQuery = "SELECT COUNT(*) as count FROM {$this->table} l 
                LEFT JOIN clients c ON l.client_id = c.id
                LEFT JOIN brands b ON l.brand_id = b.id
                LEFT JOIN models m ON l.model_id = m.id
                LEFT JOIN technicians t ON l.technician_id = t.id
                $whereClause";
            $filteredResult = $db->fetch($filteredQuery, $params);
            $filteredRecords = $filteredResult['count'];
        } else {
            $filteredRecords = $totalRecords;
        }
        
        // Order
        $orderColumn = $columns[$order['column']] ?? 'l.created_at';
        $orderDir = strtoupper($order['dir']) === 'ASC' ? 'ASC' : 'DESC';
        
        // Optimized query with indexes
        $query = "
            SELECT l.id, l.input_date, l.serial_number, l.windows_license_type,
                   c.name as client_name,
                   b.name as brand_name,
                   m.name as model_name,
                   o.name as office_type_name,
                   t.name as technician_name
            FROM {$this->table} l
            LEFT JOIN clients c ON l.client_id = c.id
            LEFT JOIN brands b ON l.brand_id = b.id
            LEFT JOIN models m ON l.model_id = m.id
            LEFT JOIN office_types o ON l.office_type_id = o.id
            LEFT JOIN technicians t ON l.technician_id = t.id
            $whereClause
            ORDER BY $orderColumn $orderDir
            LIMIT $start, $length
        ";
        
        $data = $db->fetchAll($query, $params);
        
        // Format data for DataTables
        $response = [
            'draw' => $draw,
            'recordsTotal' => $totalRecords,
            'recordsFiltered' => $filteredRecords,
            'data' => []
        ];
        
        $no = $start + 1;
        foreach ($data as $row) {
            $response['data'][] = [
                'no' => $no++,
                'input_date' => date('d M Y', strtotime($row['input_date'] ?? 'now')),
                'client_name' => htmlspecialchars($row['client_name'] ?? '-'),
                'brand_name' => htmlspecialchars($row['brand_name'] ?? '-'),
                'model_name' => htmlspecialchars($row['model_name'] ?? '-'),
                'serial_number' => htmlspecialchars($row['serial_number'] ?? '-'),
                'windows_license_type' => '<span class="badge badge-primary">' . htmlspecialchars($row['windows_license_type'] ?? '-') . '</span>',
                'office_type_name' => htmlspecialchars($row['office_type_name'] ?? '-'),
                'technician_name' => htmlspecialchars($row['technician_name'] ?? '-'),
                'actions' => '
                    <div class="btn-group btn-group-sm">
                        <a href="' . (defined('BASE_PATH') ? BASE_PATH : '') . '/admin/laptops/' . $row['id'] . '" class="btn btn-info btn-sm" title="Lihat Detail">
                            <i class="fas fa-eye"></i>
                        </a>
                        <a href="' . (defined('BASE_PATH') ? BASE_PATH : '') . '/admin/laptops/' . $row['id'] . '/edit" class="btn btn-warning btn-sm" title="Edit">
                            <i class="fas fa-edit"></i>
                        </a>
                        <button class="btn btn-primary btn-sm" onclick="shareLaptop(' . $row['id'] . ')" title="Share">
                            <i class="fas fa-share-alt"></i>
                        </button>
                        <button class="btn btn-danger btn-sm" onclick="confirmDelete(\'' . (defined('BASE_PATH') ? BASE_PATH : '') . '/admin/laptops/' . $row['id'] . '\', \'Laptop ini\')" title="Hapus">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                '
            ];
        }
        
        return $response;
    }
}
