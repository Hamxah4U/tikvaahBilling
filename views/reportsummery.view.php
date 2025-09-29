<?php
	require 'partials/security.php';
    require 'partials/header.php';
	require 'model/Database.php';

?>

    <!-- Page Wrapper -->
<div id="wrapper">
  <!-- Sidebar -->
  <?php require 'partials/sidebar.php' ?>

    <!-- Content Wrapper -->
  <div id="content-wrapper" class="d-flex flex-column">
		<!-- Main Content -->
		<div id="content" >
			<?php
					require 'partials/nav.php';
			?>
			<div class="container-fluid">
					<!-- Page Heading -->
					<div class="d-sm-flex align-items-center justify-content-between mb-4">
							<h1 class="h3 mb-0 text-gray-800"></h1>
							<button onclick="PrintDoc2()" type="button" class="btn btn-primary"><strong>Print Report <span class="icofont-print"></span> </strong></button>
					</div>
					<!-- Content Row -->
					<div id="contentToPrint">
						<img src="../img/SHAFA.png" alt="" width="100%">

						<table class="table table-striped">							
							<thead>
								<tr><th colspan="5" style="text-align: center;">Today's Report Overview</th></tr>
								<tr>
									<th>#</th>
									<th>Service</th>
									<th>Amount(&#8358;)</th>
								</tr>								
							</thead>
							<tbody>
							</tbody>
								
								<?php
									$sql = $db->conn->prepare("SELECT service, SUM(COALESCE(`amount`)) as `ttamount`, d.Department, t.qty FROM `tikvaah_transaction` t JOIN `department_tbl` d ON t.service = d.deptID WHERE t.tdate = CURRENT_DATE() GROUP BY t.service");
									$sql->execute();
									$reportsss = $sql->fetchAll(PDO::FETCH_ASSOC);
									$total = 0;
									foreach($reportsss as $i => $report):
										$total += $report['ttamount'];
									?>
									<tr>
										<td><?= $i + 1 ?></td>
										<td><?= $report['Department'] ?></td>
										<td><?= number_format($report['ttamount'], 2) ?></td>
									</tr>
								<?php endforeach ?>								
							<tbody>
							<tr>
								<td colspan="2"><strong>Total</strong></td>
								<td><strong>&#8358;<?= number_format($total, 2) ?></strong></td>
							</tr>
						</table>
						<br/><br/>
						<table class="table table-striped">							
							<thead>
								<tr><th colspan="5" style="text-align: center;">Total Report Overview</th></tr>
								<tr>
									<th>#</th>
									<th>Service</th>
									<th>Amount(&#8358;)</th>
								</tr>								
							</thead>
							<tbody>
							</tbody>
								
								<?php
									$sql = $db->conn->prepare("SELECT `service`, t.qty, SUM(COALESCE(`amount`)) as `ttamount`, d.Department FROM `tikvaah_transaction` t JOIN `department_tbl` d ON t.service = d.deptID GROUP BY t.service");
									$sql->execute();
									$reportsss = $sql->fetchAll(PDO::FETCH_ASSOC);
									$total = 0;
									foreach($reportsss as $i => $report):
										$total += $report['ttamount'];
									?>
									<tr>
										<td><?= $i + 1 ?></td>
										<td><?= $report['Department'] ?></td>
										<td><?= number_format($report['ttamount'], 2) ?></td>
									</tr>
								<?php endforeach ?>								
							<tbody>
							<tr>
								<td colspan="2"><strong>Total</strong></td>
								<td><strong>&#8358;<?= number_format($total, 2) ?></strong></td>
							</tr>
						</table>
						<br/> <br />
						<strong><p style="margin: 0;">Printed By: <?= $_SESSION['fname']?>&nbsp; |&nbsp; Date: <?= date('d-M-Y h:i:s') ?></p></strong>
					</div>
					<!-- Content Row -->
			</div>
		</div>
<?php
  require 'partials/footer.php';
?>
<?php $date = date('d-m-Y') ?>
<script>
  function PrintDoc2() {
    const content = document.getElementById('contentToPrint').innerHTML;
    const newWindow = window.open('', '_blank', 'left=300,top=100,width=1000,height=700,toolbar=0,scrollbars=0,status=0');
    newWindow.document.write(`
      <html>
      <head>
        <title>Shafa_Global_Fertilize_refort_for_<?= $date ?>></title>
        <style>
          /* Include any styles required for the content */
          body {
            font-family: Arial, sans-serif;
          }
          table {
            width: 100%;
            border-collapse: collapse;
          }
          th, td {
            border: 1px solid #000;
            padding: 8px;
            text-align: left;
          }
          .footer {
            text-align: center;
            margin-top: 20px;
          }
        </style>
      </head>
        <body>
          ${content}
        </body>
        </html>
    `);

    newWindow.document.close();
    newWindow.onload = function () {
      newWindow.print();
    };
  }
</script>