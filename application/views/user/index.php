<?php $this->load->view('templates/header'); ?>
<?php $this->load->view('templates/sidebar'); ?>

<div class="container mt-4">
	<h2>Data User</h2>
	<a href="<?= base_url('user/tambah'); ?>" class="btn btn-primary mb-3">Tambah User</a>

	<table class="table table-bordered">
		<thead>
			<tr>
				<th>No</th>
				<th>Username</th>
				<th>Role</th>
				<th>Aksi</th>
			</tr>
		</thead>
		<tbody>
			<?php $no = 1;
			foreach ($users as $user): ?>
				<tr>
					<td><?= $no++; ?></td>
					<td><?= $user['username']; ?></td>
					<td><?= $user['role'] === 'admin' ? 'Admin' : ($user['role'] === 'kepala_bidang' ? 'Kepala Bidang' : 'FPK') ?>
					</td>
					<td>
						<a href="<?= base_url('user/edit/' . $user['id_user']); ?>"
							class="btn btn-warning btn-sm">Edit</a>
						<a href="<?= base_url('user/hapus/' . $user['id_user']); ?>" class="btn btn-danger btn-sm"
							onclick="return confirm('Yakin ingin menghapus?')">Hapus</a>
					</td>
				</tr>
			<?php endforeach; ?>
		</tbody>
	</table>
</div>
<?php $this->load->view('templates/footer'); ?>