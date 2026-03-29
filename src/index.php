<?php require_once 'config/db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Member Management - 67711392</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="bg-light">
    <div class="container mt-5">
        <h2 class="mb-4">ระบบจัดการข้อมูลสมาชิก</h2>
        
        <div class="card mb-4 shadow-sm">
            <div class="card-body">
                <form id="memberForm">
                    <div class="row">
                        <div class="col-md-3"><input type="text" name="member_id" class="form-control" placeholder="รหัสนักศึกษา" required></div>
                        <div class="col-md-4"><input type="text" name="fullname" class="form-control" placeholder="ชื่อ-นามสกุล" required></div>
                        <div class="col-md-3"><input type="text" name="faculty" class="form-control" placeholder="คณะ" required></div>
                        <div class="col-md-2"><button type="submit" class="btn btn-primary w-100">เพิ่มข้อมูล</button></div>
                    </div>
                </form>
            </div>
        </div>

        <table class="table table-bordered bg-white shadow-sm">
            <thead class="table-dark">
                <tr>
                    <th>รหัสสมาชิก</th>
                    <th>ชื่อ-นามสกุล</th>
                    <th>คณะ</th>
                    <th>จัดการ</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $stmt = $conn->query("SELECT * FROM members ORDER BY id DESC");
                while($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                    echo "<tr>
                        <td>{$row['member_id']}</td>
                        <td>{$row['fullname']}</td>
                        <td>{$row['faculty']}</td>
                        <td>
                            <button class='btn btn-warning btn-sm' onclick='editMember({$row['id']})'>แก้ไข</button>
                            <button class='btn btn-danger btn-sm' onclick='deleteMember({$row['id']})'>ลบ</button>
                        </td>
                    </tr>";
                }
                ?>
            </tbody>
        </table>
    </div>

    <!-- Modal แก้ไขข้อมูล -->
    <div class="modal fade" id="editModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">แก้ไขข้อมูลสมาชิก</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="editForm">
                        <input type="hidden" id="editId" name="id">
                        <div class="mb-3">
                            <label class="form-label">รหัสนักศึกษา</label>
                            <input type="text" id="editMemberId" name="member_id" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">ชื่อ-นามสกุล</label>
                            <input type="text" id="editFullname" name="fullname" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">คณะ</label>
                            <input type="text" id="editFaculty" name="faculty" class="form-control" required>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">ยกเลิก</button>
                    <button type="button" class="btn btn-primary" onclick="saveEdit()">บันทึกการเปลี่ยนแปลง</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    // ส่งข้อมูลเพิ่มสมาชิก (AJAX)
    $('#memberForm').submit(function(e) {
        e.preventDefault();
        $.post('action/menber_action.php', $(this).serialize() + '&action=add', function(res) {
            if(res === 'success') {
                $('#memberForm')[0].reset();
                location.reload();
            } else {
                alert(res);
            }
        });
    });

    // เปิด modal แก้ไข
    function editMember(id) {
        $.get('action/menber_action.php', {id: id, action: 'get'}, function(res) {
            const data = JSON.parse(res);
            $('#editId').val(data.id);
            $('#editMemberId').val(data.member_id);
            $('#editFullname').val(data.fullname);
            $('#editFaculty').val(data.faculty);
            
            const editModal = new bootstrap.Modal(document.getElementById('editModal'));
            editModal.show();
        });
    }

    // บันทึกการแก้ไข
    function saveEdit() {
        $.post('action/menber_action.php', {
            id: $('#editId').val(),
            member_id: $('#editMemberId').val(),
            fullname: $('#editFullname').val(),
            faculty: $('#editFaculty').val(),
            action: 'edit'
        }, function(res) {
            if(res === 'success') {
                location.reload();
            } else {
                alert(res);
            }
        });
    }

    // ลบสมาชิกพร้อมการยืนยัน (SweetAlert2 แทน jQuery Confirm)
    function deleteMember(id) {
        Swal.fire({
            title: 'ยืนยันการลบ?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'ลบเลย',
            cancelButtonText: 'ยกเลิก'
        }).then((result) => {
            if (result.isConfirmed) {
                $.post('action/menber_action.php', {id: id, action: 'delete'}, function(res) {
                    if(res === 'success') location.reload();
                    else alert(res);
                });
            }
        });
    }
    </script>
</body>
</html>