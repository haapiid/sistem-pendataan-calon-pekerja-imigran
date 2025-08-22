<?php $this->load->view('templates/header'); ?>
<?php $this->load->view('templates/sidebar'); ?>

<div class="container mt-4">
	<h2>Tambah User</h2>
	<form method="post">
		<div class="mb-3">
			<label>Username</label>
			<input type="text" name="username" class="form-control" required>
		</div>
		<div class="mb-3">
			<label>Password</label>
			<input type="password" name="password" class="form-control" required>
		</div>
		<div class="mb-3">
			<label>Role</label>
			<select name="role" class="form-control" required>
				<option value="admin">Admin</option>
				<option value="kepala_bidang">Kepala Bidang</option>
				<option value="fpk">FPK</option>
			</select>
		</div>
		<button type="submit" class="btn btn-success">Simpan</button>
		<a href="<?= base_url('user'); ?>" class="btn btn-secondary">Kembali</a>
	</form>
</div>