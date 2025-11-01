<?php
// Include config file
require_once "../core/db.php";

// Get format from URL
$format = isset($_GET['format']) ? $_GET['format'] : 'excel';

// Initialize WHERE clause and parameters
$where_clause = "";
$params = [];
$param_types = "";

// Check for filter parameters and append to WHERE clause
if(isset($_GET['from_date']) && !empty($_GET['from_date'])){
    $where_clause .= " AND o.order_date >= ?";
    $params[] = $_GET['from_date'];
    $param_types .= "s";
}
if(isset($_GET['to_date']) && !empty($_GET['to_date'])){
    $where_clause .= " AND o.order_date <= ?";
    $params[] = $_GET['to_date'];
    $param_types .= "s";
}
if(isset($_GET['brand']) && !empty($_GET['brand'])){
    $where_clause .= " AND p.brand LIKE ?";
    $params[] = "%" . $_GET['brand'] . "%";
    $param_types .= "s";
}
if(isset($_GET['product_code']) && !empty($_GET['product_code'])){
    $where_clause .= " AND p.product_code LIKE ?";
    $params[] = "%" . $_GET['product_code'] . "%";
    $param_types .= "s";
}
if(isset($_GET['title']) && !empty($_GET['title'])){
    $where_clause .= " AND p.title LIKE ?";
    $params[] = "%" . $_GET['title'] . "%";
    $param_types .= "s";
}

// Attempt select query execution
$sql = "SELECT
            o.order_date,
            p.brand,
            p.product_code,
            p.title,
            oi.quantity_cartons,
            oi.quantity_pieces,
            (oi.quantity_cartons * p.items_per_carton) + oi.quantity_pieces AS total_pieces
        FROM orders o
        JOIN order_items oi ON o.id = oi.order_id
        JOIN products p ON oi.product_id = p.id
        WHERE 1=1"
        . $where_clause .
        " ORDER BY o.order_date DESC";

if($stmt = mysqli_prepare($link, $sql)){
    if(!empty($params)){
        mysqli_stmt_bind_param($stmt, $param_types, ...$params);
    }
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
}

if($format == 'pdf'){
    // PDF Export
    require_once('../../vendor/autoload.php');
    $pdf = new TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);
    $pdf->SetCreator(PDF_CREATOR);
    $pdf->SetTitle('Sales Report');
    $pdf->SetHeaderData('', '', 'Sales Report', '');
    $pdf->setHeaderFont(Array(PDF_FONT_NAME_MAIN, '', PDF_FONT_SIZE_MAIN));
    $pdf->setFooterFont(Array(PDF_FONT_NAME_DATA, '', PDF_FONT_SIZE_DATA));
    $pdf->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);
    $pdf->SetMargins(PDF_MARGIN_LEFT, PDF_MARGIN_TOP, PDF_MARGIN_RIGHT);
    $pdf->SetHeaderMargin(PDF_MARGIN_HEADER);
    $pdf->SetFooterMargin(PDF_MARGIN_FOOTER);
    $pdf->SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);
    $pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);
    $pdf->setFontSubsetting(true);
    $pdf->SetFont('dejavusans', '', 12, '', true);
    $pdf->AddPage();
    $html = '<table>
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Brand</th>
                        <th>Product Code</th>
                        <th>Name</th>
                        <th>Cartons Sold</th>
                        <th>Pieces Sold</th>
                        <th>Total Pieces</th>
                    </tr>
                </thead>
                <tbody>';
    while($row = mysqli_fetch_array($result)){
        $html .= '<tr>
                    <td>' . date("Y-m-d", strtotime($row['order_date'])) . '</td>
                    <td>' . $row['brand'] . '</td>
                    <td>' . $row['product_code'] . '</td>
                    <td>' . $row['title'] . '</td>
                    <td>' . $row['quantity_cartons'] . '</td>
                    <td>' . $row['quantity_pieces'] . '</td>
                    <td>' . $row['total_pieces'] . '</td>
                </tr>';
    }
    $html .= '</tbody></table>';
    $pdf->writeHTML($html, true, false, true, false, '');
    $pdf->Output('sales_report.pdf', 'D');
} else {
    // Excel Export
    header('Content-Type: application/vnd.ms-excel');
    header('Content-Disposition: attachment;filename="sales_report.xls"');
    header('Cache-Control: max-age=0');
    $output = "<table>
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Brand</th>
                        <th>Product Code</th>
                        <th>Name</th>
                        <th>Cartons Sold</th>
                        <th>Pieces Sold</th>
                        <th>Total Pieces</th>
                    </tr>
                </thead>
                <tbody>";
    while($row = mysqli_fetch_array($result)){
        $output .= '<tr>
                        <td>' . date("Y-m-d", strtotime($row['order_date'])) . '</td>
                        <td>' . $row['brand'] . '</td>
                        <td>' . $row['product_code'] . '</td>
                        <td>' . $row['title'] . '</td>
                        <td>' . $row['quantity_cartons'] . '</td>
                        <td>' . $row['quantity_pieces'] . '</td>
                        <td>' . $row['total_pieces'] . '</td>
                    </tr>';
    }
    $output .= '</tbody></table>';
    echo $output;
}

// Close connection
mysqli_close($link);
?>