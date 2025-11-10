<?php $this->load->view('common/header'); ?>

<br>
<div class="page-header">
	<div class="page-block">
		<div class="row align-items-center">
			<div class="col-md-12">
				<div class="page-header-title">
					<h4 class="m-b-10 text-primary"><i class="fa-solid fa-list-check"></i> Activity Log</h4>
				</div>
			</div>
		</div>
	</div>
</div>

<div class="row">    
	<div class="col-sm-12">
		<div class="card">
			<div class="card-body">
				<table id="activityTable" class="display table table-bordered" style="width:100%">
					<h5 class="text-info"><i class="fa-solid fa-list"></i> Recent Activities</h5><hr>
					<thead>
						<tr>
							<th>#</th>
							<th>User</th>
							<th>Action</th>
							<th>Entity</th>
							<th>Bill No</th>
							<th>Bill Item ID</th>
							<th>Details</th>
							<th>Time</th>
						</tr>
					</thead>
					<tbody>
						<?php $i=0; foreach ($logs as $log): $i++; ?>
						<tr>
							<td class="text-left"><?php echo $i; ?></td>
							<td class="text-left"><?php echo htmlspecialchars($log['user_name'] ?: ($log['user_name_joined'] ?? 'Unknown')); ?></td>
							<td class="text-left"><?php echo htmlspecialchars($log['action']); ?></td>
							<td class="text-left"><?php echo htmlspecialchars($log['entity']); ?></td>
							<td class="text-left"><?php echo htmlspecialchars($log['bill_no'] ?? ''); ?></td>
							<td class="text-left"><?php echo htmlspecialchars($log['bill_id'] ?? ''); ?></td>
							<td class="text-left">
								<?php
									$details = $log['details'];
									if (!empty($details)) {
										$json = json_decode($details, true);
										if (json_last_error() === JSON_ERROR_NONE) {
											echo '<pre style="margin:0;">'.htmlspecialchars(json_encode($json, JSON_PRETTY_PRINT)).'</pre>';
										} else {
											echo htmlspecialchars($details);
										}
									}
								?>
							</td>
							<td class="text-left"><?php $timestamp = strtotime($log['created_at']); $formattedDate = date('M d, Y h:i A', $timestamp); echo $formattedDate; ?></td>
						</tr>
						<?php endforeach; ?>
					</tbody>
				</table>
			</div>
		</div>
	</div>
</div>

<?php $this->load->view('common/footer'); ?>

<script>
	$(document).ready(function() {
		$('#activityTable').DataTable({
			dom: '<"top-section"lfB>rt<"bottom-section"ip>',
			buttons: ['copy', 'csv', 'excel', 'pdf', 'print']
		});
	});
</script>


