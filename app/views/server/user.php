<h2 class="mb-4">Quản lý tài khoản người dùng</h2>

<table class="table table-bordered align-middle">
<thead class="table-light">
<tr>
    <th>ID</th>
    <th>Họ tên</th>
    <th>Email</th>
    <th>Điện thoại</th>
    <th>Role</th>
    <th>Ngày tạo</th>
    <th width="120">Hành động</th>
</tr>
</thead>

<tbody>
<?php foreach($users as $u): ?>
<tr>
    <td>#<?= $u['id'] ?></td>

    <td class="fw-semibold">
        <?= htmlspecialchars($u['full_name']) ?>
    </td>

    <td><?= htmlspecialchars($u['email']) ?></td>

    <td><?= htmlspecialchars($u['phone']) ?></td>

    <td>
        <?= htmlspecialchars($u['role']) ?>
        <!-- <span class="badge 
            <?= $u['role']=='admin' ? 'bg-danger' : 'bg-secondary' ?>">
            <?= ucfirst($u['role']) ?>
        </span> -->
    </td>

    <td>
        <?= date('d/m/Y H:i', strtotime($u['created_at'])) ?>
    </td>

    <td>
        <form method="post" class="d-inline">
            <input type="hidden" name="id" value="<?= $u['id'] ?>">

            <button name="edit" class="btn btn-warning btn-sm">
                ✏️
            </button>

            <button name="delete"
                class="btn btn-danger btn-sm"
                onclick="return confirm('Xóa tài khoản này?')">
                🗑️
            </button>
        </form>
    </td>

</tr>
<?php endforeach; ?>
</tbody>
</table>

<?php if (!empty($message)): ?>
<script>
    alert("<?= $message ?>");
</script>
<?php endif; ?>

<?php if($isModal): ?>
<div class="modal show d-block">
<div class="modal-dialog">
<form method="post" class="modal-content">

<input type="hidden" name="id" value="<?= $userModal['id'] ?>">

<div class="modal-header">
<h5 class="modal-title">
✏️ Chỉnh sửa tài khoản
</h5>
<button name="close_modal" class="btn-close"></button>
</div>

<div class="modal-body">

<!-- Họ tên -->
<div class="mb-3">
<label class="form-label">Họ tên</label>
<input type="text"
       name="full_name"
       class="form-control"
       value="<?= htmlspecialchars($userModal['full_name']) ?>"
       required>
</div>

<!-- Email -->
<div class="mb-3">
<label class="form-label">Email</label>
<input type="email"
       name="email"
       class="form-control"
       value="<?= htmlspecialchars($userModal['email']) ?>"
       required>
</div>

<!-- Phone -->
<div class="mb-3">
<label class="form-label">Điện thoại</label>
<input type="text"
       name="phone"
       class="form-control"
       value="<?= htmlspecialchars($userModal['phone']) ?>">
</div>

<!-- Role -->
<div class="mb-3">
<label class="form-label">Phân quyền</label>
<select name="role" class="form-select">

    <option value="user"
        <?= $userModal['role']=='user'?'selected':'' ?>>
        User
    </option>

    <option value="admin"
        <?= $userModal['role']=='admin'?'selected':'' ?>>
        Admin
    </option>

</select>
</div>

</div>

<div class="modal-footer">
<button name="submitModal" class="btn btn-primary">
💾 Lưu thay đổi
</button>

<button name="close_modal" class="btn btn-secondary">
Đóng
</button>
</div>

</form>
</div>
</div>

<div class="modal-backdrop show"></div>

<script>
document.body.classList.add('modal-open');
</script>
<?php endif; ?>