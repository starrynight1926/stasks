# AI TODO — lara-stasks

> File lưu các việc còn tồn đọng cho AI làm tiếp. Việc nào xong thì gạch `~~...~~` hoặc xoá.

## Từ note/05-07-2026.txt — Popup & Sub-tasks nâng cao

Nguồn ý tưởng: [note/05-07-2026.txt](note/05-07-2026.txt). Hiện trạng check ngày 2026-12-14 ở nhánh `third`.

### 1. Popup chi tiết khi click card Kanban
- Hiện: click card trên `resources/views/tasks/board.blade.php` đi sang trang `tasks/show` (full page).
- Cần: modal hiện giữa màn hình, show status / assignee / priority / files / comments, cập nhật inline không rời board.

### 2. Popup cập nhật % tiến độ ngay trên Gantt (timeline)
- Hiện: `resources/views/tasks/timeline.blade.php` chỉ render thanh gantt + `progress`, không click-to-edit.
- Cần: popup nhỏ cạnh thanh, có **slider** + nút "Mark as Ready" + lưu/hủy. Nền gantt phía sau làm mờ nhẹ.

### 3. Sub-tasks thay thanh trượt + auto tính %
- Hiện: `Task.subtasks()` relation có (parent_id self-ref), `QuickNote.subtasks` là JSON array. UI auto tính % theo check thì chưa.
- Cần: trong popup task, thay slider bằng list sub-task; tick → tự tính % (vd 2/4 = 50%).

### 4. Nested sub-tasks nhiều cấp (ít nhất 3 cấp)
- Hiện: schema OK (parent_id self-ref ở `tasks`), UI chưa render lồng.
- Cần: UI render nested, mỗi level thụt vào, giữ gọn.

### 5. Trọng số (weight %) cho từng sub-task
- Hiện: **chưa có cột `weight`** trong migration. `grep -r weight app/Models` không hit gì liên quan.
- Cần: migration thêm `weight TINYINT UNSIGNED` (0–100) vào `tasks` (hoặc vào JSON `subtasks` của QuickNote). Tổng % task cha = Σ(sub.weight × sub.done).
- Lưu ý: giữ tương thích dữ liệu cũ (default weight = chia đều nếu null).

### 6. "Mark as Ready" toggle cho mỗi sub-task
- Hiện: chưa có field/UI.
- Cần: field `ready` (bool) riêng với `done`, hoặc dùng `status` enum nếu đã có. Mỗi sub-task lớn 1 khung riêng (form-like) có toggle "Mark as Ready".

---

## Thứ tự khuyến nghị
1. Thêm `weight` + UI sub-task có trọng số + auto tính % (vì 3-4-5 cùng khu).
2. Popup chi tiết Kanban (dùng lại UI sub-task ở trên).
3. Popup slider Gantt (nhẹ nhất, làm cuối).

## Nhắc nhở ràng buộc
- Auth qua `simple.auth` (session-based, KHÔNG `auth()->user()`); user hiện tại = `session('member_id')`.
- SQLite + WAL — migration nên nhẹ, tránh lock lâu.
- Không truncate/xoá data user khi migrate. Default an toàn cho record cũ.
