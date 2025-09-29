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
      <div id="content">
        <!-- Topbar -->
        <?php  require 'partials/nav.php';?>

				<!-- Begin Page Content -->
				<div class="container-fluid">
					<div class="d-sm-flex align-items-center justify-content-between mb-4">
						<h1 class="h3 mb-0 text-gray-800"></h1>
						<a href="#" clas="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm"><i clas="fas fa-download fa-sm text-white-50"></i></a>
					</div>
						<!-- Content Row -->
					<div class="table table-responsive">
						<table id="customers" class="table table-striped table-hover table-nwrap">
							<thead>
								<tr>
								<th>#</th>
								<th>TCODE</th>
								<th>Customer</th>
								<th>Service</th>
								<th>Price</th>
								<th>Qty</th>
								<th>Amout</th>
								<th>Date</th>
								<th>Time</th>
								<th>Status</th>
								<th>Serve by</th>
							</tr>
							</thead>
							<tbody>
								<?php
										$query = $db->conn->prepare('SELECT * FROM `tikvaah_transaction` JOIN department_tbl ON service = department_tbl.deptID ORDER BY id DESC');
										$query->execute();
										$rows = $query->fetchAll(PDO::FETCH_ASSOC);
										$i = 1;
										foreach($rows as $row): ?>
										<tr>
											<td><?= $i++; ?></td>
											<td><?= $row['code'] ?></td>
											<td><?= $row['customer_name'] ?></td>
											<td><?= $row['Department'] ?></td>
											<td><?= $row['price'] ?></td>
											<td><?= $row['qty'] ?></td>
											<td><?= $row['amount'] ?></td>
											<td><?= $row['tdate'] ?></td>
											<td><?= $row['ttime'] ?></td>
											<td><?= $row['status'] ?></td>
											<td><?= $row['tuser'] ?></td>
										</tr>
								<?php endforeach?>
							</tbody>
						</table>
					</div>
					<div id="reportResult" class="table-responsive"></div>

					<div id="reportResults" class="mt-4 table-responsive"></div>
				</div>
      </div>

<?php require 'partials/footer.php'; ?>
<script>
	$(document).ready(function () {
		$('#customers').DataTable();
	});	
</script>