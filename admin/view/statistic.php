<div style="display: flex; justify-content: center;">
    <div id="myChart" style="width:100%; max-width:600px; height:500px;"></div>
    <div id="myChartNew" style="width:100%; max-width:600px; height:500px;"></div>
</div>

<script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>
<script type="text/javascript">
    google.charts.load('current', {
        'packages': ['corechart']
    });
    google.charts.setOnLoadCallback(drawChart);

    function drawChart() {
        // Lấy dữ liệu từ PHP
        const data = google.visualization.arrayToDataTable([
            ['Tên Sản Phẩm', 'Số lượng'],
            <?php
            $dataRows = [];
            foreach ($products as $p) {
                $ten = addslashes($p['TenSanPham']); // escape ký tự đặc biệt
                $soLuong = (int)$p['SoLuong']; // ép kiểu số nguyên
                $dataRows[] = "['{$ten}', {$soLuong}]";
            }
            echo implode(",", $dataRows);
            ?>
        ]);

        // Tuỳ chọn biểu đồ
        const options = {
            title: 'Thống kê sản phẩm',
            legend: {
                position: 'none'
            }
        };

        // Vẽ biểu đồ
        const chart = new google.visualization.BarChart(document.getElementById('myChart'));
        chart.draw(data, options);
    }
    ////////// Biểu đồ tròn////
    google.charts.load('current', {
        'packages': ['corechart']
    });
    google.charts.setOnLoadCallback(drawChartNew);

    function drawChartNew() {

        // Set Data
        const dataNew = google.visualization.arrayToDataTable([
            ['Tên danh mục', 'Số lượng'],
            <?php
            $dataRowsNew = [];
            foreach ($coutProByCate as $cate) {
                $tenDanhMuc = addslashes($cate['TenDanhMuc']);
                $soLuong = (int)$cate['SoLuong'];
                $dataRowsNew[] = "['{$tenDanhMuc}', {$soLuong}]";
            }
            echo implode(",", $dataRowsNew);
            ?>
        ]);

        // Set Options
        const optionsNew = {
            title: 'Thống kê số lượng sản phẩm theo danh mục',
            pieHole: 0.4,
        };

        // Draw
        const chartNew = new google.visualization.PieChart(document.getElementById('myChartNew'));
        chartNew.draw(dataNew, optionsNew);

    }
</script>