<?php
require_once __DIR__ .'/../init/db.php';

class DbSelector extends Db {

    private function handleSelect(string $queryType) {
        $c = isset($_GET['c_value']) ? (float)$_GET['c_value'] : 10000;

        if ($queryType === 'tenThousands') {

            $sql = "
                SELECT 
                    c.id_client,
                    c.first_name,
                    c.last_name,
                    SUM(b.principal) AS total_principal
                FROM client c
                JOIN account a ON c.id_client = a.id_client
                JOIN balance b ON a.id_account = b.id_account
                WHERE b.balance_date = '2025-03-31'
                GROUP BY c.id_client
                HAVING total_principal > :c
            ";

            $stmt = $this->query($sql, ['c' => $c]);

        } elseif ($queryType === 'top10') {

            $sql = "
                SELECT 
                    c.id_client,
                    c.first_name,
                    c.last_name,
                    SUM(b.principal + b.interest + b.fees) AS total_debt
                FROM client c
                JOIN account a ON c.id_client = a.id_client
                JOIN balance b ON a.id_account = b.id_account
                WHERE b.balance_date = '2025-03-31'
                GROUP BY c.id_client
                ORDER BY total_debt DESC
                LIMIT 10
            ";

            $stmt = $this->query($sql);

        } else {
            return [];
        }

        return $stmt->fetchAll();
    }

    private function selectorBootstrap() {
        $selected = $_GET['q'] ?? '';
        $c_value = $_GET['c_value'] ?? 10000;

        return '
        <form method="GET" class="mb-3">
            <div class="d-flex gap-2 align-items-end">
                <div class="d-flex flex-column">
                    <label for="c_value" class="form-label">Práh jistiny (c):</label>
                    <input type="number" name="c_value" id="c_value" value="'.htmlspecialchars($c_value).'" class="form-control" style="width: 150px;">
                </div>

                <div class="d-flex flex-column">
                    <label for="q" class="form-label">Vyber dotaz:</label>
                    <select name="q" id="q" class="form-select" onchange="this.form.submit()">
                        <option value="">-- Vyber --</option>
                        <option value="tenThousands" '.($selected === 'tenThousands' ? 'selected' : '').'>Klienti s jistinou > c</option>
                        <option value="top10" '.($selected === 'top10' ? 'selected' : '').'>TOP 10 klientů podle pohledávky</option>
                    </select>
                </div>

                <div class="d-flex flex-column">
                    <label class="form-label">&nbsp;</label>
                    <button type="submit" class="btn btn-primary">Filtruj</button>
                </div>
            </div>
        </form>
        ';
    }

    private function table() {
        $queryType = $_GET['q'] ?? '';

        if (!$queryType) {
            return '<div class="alert alert-info">Vyber dotaz a případně zadej hodnotu c</div>';
        }

        $rows = $this->handleSelect($queryType);

        if (!$rows) {
            return '<div class="alert alert-warning">Žádná data</div>';
        }

        $html = '<table class="table table-bordered table-striped table-hover">';
        $html .= '<thead><tr>';
        foreach (array_keys($rows[0]) as $col) {
            $html .= "<th>$col</th>";
        }
        $html .= '</tr></thead><tbody>';

        foreach ($rows as $row) {
            $html .= '<tr>';
            foreach ($row as $value) {
                $html .= "<td>$value</td>";
            }
            $html .= '</tr>';
        }

        $html .= '</tbody></table>';

        return $html;
    }

    public function render() {
        echo '
        <section id="main" class="p-4">
            <div class="row">
                <div class="offset-0 offset-xxl-2 col-12 col-xxl-8">
                    <div class="d-flex align-items-center justify-content-center">' .
                        $this->selectorBootstrap() .
                    '</div>
                </div>

                <div class="offset-0 offset-xxl-2 col-12 col-xxl-8 mt-4">
                    <div class="d-flex align-items-center justify-content-center">' .
                        $this->table() .
                    '</div>
                </div>
            </div>
        </section>
        ';
    }
}
?>