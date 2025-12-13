<?php
session_start();
include("../INCLUDE/connection.php");
$user_id = $_SESSION['user_id'] ?? null;
if (!$user_id) { echo "Unauthorized"; exit; }
$album_id = isset($_GET['album_id']) ? intval($_GET['album_id']) : 0;
$stmt = $con->prepare("SELECT id AS photo_id, file_name, title FROM photos WHERE album_id = ? AND user_id = ?");
$stmt->bind_param("ii", $album_id, $user_id);
$stmt->execute();
$res = $stmt->get_result();
echo '<div class="photo-controls" style="display:flex;align-items:center;gap:12px;margin:12px 0;">';
echo '<button type="button" id="selectPhotoBtn">Select Photos</button>';
echo '<button type="button" id="sharePhotoBtn" disabled style="display:none;padding:10px 18px;background:#5cb85c;color:#fff;border:none;border-radius:6px;cursor:pointer;">Share Selected Photos</button>';
echo '<div style="margin-left:16px;"><label style="display:block;margin-bottom:6px;">Select users to share with (hold Ctrl/Cmd):</label><select id="photoUserSelect" multiple style="min-width:220px;min-height:80px;">';
$uq = $con->prepare("SELECT id, name, email FROM user_master WHERE id != ?");
$uq->bind_param("i",$user_id);
$uq->execute();
$ur = $uq->get_result();
while ($u = $ur->fetch_assoc()) {
    echo '<option value="'.htmlspecialchars($u['id'],ENT_QUOTES,'UTF-8').'">'.
         htmlspecialchars($u['name'],ENT_QUOTES,'UTF-8').' — '.
         htmlspecialchars($u['email'],ENT_QUOTES,'UTF-8').'</option>';
}
echo '</select></div></div>';
echo '<div id="photosGrid" style="display:flex;flex-wrap:wrap;">';
while ($row = $res->fetch_assoc()) {
    $pid = htmlspecialchars($row['photo_id'],ENT_QUOTES,'UTF-8');
    $title = htmlspecialchars($row['title'] ?? '',ENT_QUOTES,'UTF-8');
    $file = htmlspecialchars($row['file_name'],ENT_QUOTES,'UTF-8');
    echo '<div class="photo-box" data-photo-id="'.$pid.'" style="position:relative;width:200px;margin:10px;border-radius:6px;overflow:hidden;text-align:center;background:#fff;padding:8px;">';
    echo '<input type="checkbox" class="photo-checkbox" value="'.$pid.'" name="selected_photos[]" style="position:absolute;top:8px;right:8px;display:none;">';
    echo '<img src="'.($file ?: 'placeholder.png').'" alt="'.($title?:'photo').'" style="width:100%;height:140px;object-fit:cover;display:block;">';
    echo '<div style="padding:6px 0;">'.($title?:'Unnamed').'</div>';
    echo '</div>';
}
echo '</div>';
?>
<script>
(function(){
    const selectBtn = document.getElementById('selectPhotoBtn');
    const shareBtn = document.getElementById('sharePhotoBtn');
    const photoUserSelect = document.getElementById('photoUserSelect');
    function updateShareButton(){
        const checked = document.querySelectorAll('.photo-checkbox:checked').length;
        const users = photoUserSelect.selectedOptions.length;
        shareBtn.disabled = !(checked>0 && users>0);
    }
    document.addEventListener('change', function(e){
        if (e.target && e.target.classList.contains('photo-checkbox')) updateShareButton();
    });
    selectBtn.addEventListener('click', function(){
        document.querySelectorAll('.photo-checkbox').forEach(cb=>cb.style.display='inline-block');
        shareBtn.style.display='inline-block';
        selectBtn.style.display='none';
    });
    shareBtn.addEventListener('click', function(){
        const selectedPhotos = Array.from(document.querySelectorAll('.photo-checkbox:checked')).map(cb=>cb.value);
        const selectedUsers = Array.from(photoUserSelect.selectedOptions).map(o=>o.value);
        if (!selectedPhotos.length || !selectedUsers.length) return;
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = 'process_share_photo.php';
        selectedPhotos.forEach(p=>{
            const i = document.createElement('input'); i.type='hidden'; i.name='selected_photos[]'; i.value=p; form.appendChild(i);
        });
        selectedUsers.forEach(u=>{
            const i = document.createElement('input'); i.type='hidden'; i.name='share_to[]'; i.value=u; form.appendChild(i);
        });
        document.body.appendChild(form);
        form.submit();
    });
    photoUserSelect.addEventListener('change', updateShareButton);
    document.querySelectorAll('.photo-box').forEach(box=>{
        const cb = box.querySelector('.photo-checkbox');
        box.addEventListener('click', function(e){
            if (cb.style.display==='inline-block'){
                cb.checked = !cb.checked;
                updateShareButton();
                e.stopPropagation();
            }
        });
        if (cb) cb.addEventListener('click', function(e){ e.stopPropagation(); updateShareButton(); });
    });
})();
</script>
