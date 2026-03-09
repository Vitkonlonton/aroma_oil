<div id="db_feedback">
    <h2 class="text-center mb-3">Danh sách phản hồi của khách hàng</h2>
    <?php if (empty($feedbacks)): ?>
    <p class="text-center">Chưa có phản hồi nào từ khách hàng!</p>
    <?php else: ?>
    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>STT</th>
                <th>Họ và tên</th>
                <th>Email</th>
                <th>Số điện thoại</th>
                <th>Nội dung</th>
                <th>Ngày gửi</th>
                <th>Hành động</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($feedbacks as $i => $fb): ?>
            <tr>
                <td><?= $i + 1 ?></td>
                <td><?= htmlspecialchars($fb['fullname']) ?></td>
                <td><?= htmlspecialchars($fb['email']) ?></td>
                <td><?= htmlspecialchars($fb['phone']) ?></td>
                <td><?= nl2br(htmlspecialchars($fb['content'])) ?></td>
                <td><?= date('d/m/Y H:i:s', strtotime($fb['created_at'])) ?></td>
                <td>
                    <form method="POST" action="">
                        <input type="hidden" name="id" value="<?= $fb['id'] ?>">
                        <!-- Nút đánh dấu đã xem -->
                        <button type="submit" name="mark_seen" class="btn btn-sm btn-primary"
                            <?= $fb['status'] == 1 ? 'disabled' : '' ?>>
                            Đã xem
                        </button>

                        <!-- Nút Gửi mail -->
                        <?php if (!empty($fb['email'])): ?>
                        <!-- <a href="mailto:<?= $fb['email'] ?>" class="btn btn-sm btn-success" title="Gửi email">
                            <i class="bi bi-envelope-fill"></i>
                        </a> -->
                        <button type="button" class="btn btn-sm btn-success" title="Gửi email" data-bs-toggle="modal"
                            data-bs-target="#emailModal" data-id="<?= $fb['id'] ?>" data-email="<?= $fb['email'] ?>"
                            data-name="<?= $fb['fullname'] ?>">
                            <i class="bi bi-envelope-fill"></i>
                        </button>

                        <?php endif; ?>

                        <!-- Nút Gọi điện -->
                        <?php if (!empty($fb['phone'])): ?>
                        <a href="tel:<?= $fb['phone'] ?>" class="btn btn-sm btn-warning" title="Gọi điện">
                            <i class="bi bi-telephone-fill"></i>
                        </a>
                        <?php endif; ?>
                    </form>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <?php endif; ?>
</div>

<div class="modal fade" id="emailModal" tabindex="-1" aria-labelledby="emailModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <form method="POST" action="">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="emailModalLabel">Gửi Email</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Đóng"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="email_to" id="email_to">
                    <input type="hidden" name="name_to" id="name_to">
                    <input type="hidden" name="id_feedback" id="id_feedback">

                    <div class="mb-3">
                        <label for="email_subject" class="form-label">Tiêu đề</label>
                        <input type="text" class="form-control" name="email_subject" required>
                    </div>
                    <div class="mb-3">
                        <label for="email_body" class="form-label">Nội dung</label>
                        <textarea class="form-control" name="email_body" rows="5" required></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" name="send_custom_email" class="btn btn-primary">Gửi</button>
                </div>
            </div>
        </form>
    </div>
</div>


<script>
document.addEventListener("DOMContentLoaded", function() {
    const emailModal = document.getElementById("emailModal");

    emailModal.addEventListener("show.bs.modal", function(event) {
        const button = event.relatedTarget;

        // Lấy dữ liệu từ nút
        const email = button.getAttribute("data-email");
        const name = button.getAttribute("data-name");
        const id = button.getAttribute("data-id");

        // Gán vào các input hidden trong modal
        document.getElementById("email_to").value = email;
        document.getElementById("name_to").value = name;
        document.getElementById("id_feedback").value = id;
    });
});
</script>