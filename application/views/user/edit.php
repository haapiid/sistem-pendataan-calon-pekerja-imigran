<?php $this->load->view('templates/header'); ?>
<?php $this->load->view('templates/sidebar'); ?>

<div class="container mt-4">
	<h2>Edit User</h2>
	<form method="post">
		<div class="mb-3">
			<label>Username</label>
			<input type="text" name="username" class="form-control" value="<?= $user['username']; ?>" required>
		</div>
		<div class="mb-3">
			<label>Password (Biarkan kosong jika tidak ingin mengubah)</label>
			<input type="password" name="password" class="form-control">
		</div>
		<div class="mb-3">
			<label>Role</label>
			<select name="role" class="form-control" required>
				<option value="admin" <?= $user['role'] == 'admin' ? 'selected' : ''; ?>>Admin</option>
				<option value="kepala_bidang" <?= $user['role'] == 'kepala_bidang' ? 'selected' : ''; ?>>Kepala Bidang
				</option>
			</select>
		</div>
		<button type="submit" class="btn btn-success">Simpan</button>
		<a href="<?= base_url('user'); ?>" class="btn btn-secondary">Kembali</a>
	</form>
</div>