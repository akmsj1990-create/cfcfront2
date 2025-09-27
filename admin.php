<?php
$dir = __DIR__.'/users';
$files = glob($dir.'/*.json');
$dataList = [];
foreach($files as $file){
    $data = json_decode(file_get_contents($file),true);
    $data['lastPage'] = $data['lastPage'] ?? 'غير معروف';
    $data['active'] = $data['active'] ?? false;
    $dataList[] = $data;
}
?>
<!DOCTYPE html>
<html lang="ar">
<head>
<meta charset="UTF-8">
<title>لوحة الإدارة</title>
<style>
body { font-family: Arial; margin:20px; }
.user-grid { display:flex; flex-wrap: wrap; gap:10px; }
.user-box { border:1px solid #ccc; padding:10px; width:180px; cursor:pointer; border-radius:5px; position: relative; }
.status { position:absolute; top:5px; right:5px; width:12px; height:12px; border-radius:50%; }
.status.active { background:green; }
.status.inactive { background:red; }
button { margin-top:5px; }
.modal { display:none; position:fixed; top:0; left:0;width:100%; height:100%; background:rgba(0,0,0,0.5); justify-content:center; align-items:center; }
.modal-content { background:white; padding:20px; border-radius:5px; max-width:600px; max-height:80%; overflow:auto; }
.close-btn { float:right; cursor:pointer; font-weight:bold; }
pre { background:#f4f4f4; padding:5px; }
</style>
</head>
<body>
<h2>لوحة الإدارة</h2>
<div id="userGrid" class="user-grid"></div>

<div id="modal" class="modal" onclick="closeModal(event)">
    <div class="modal-content" id="modalContent">
        <span class="close-btn" onclick="closeModal(event)">×</span>
        <div id="modalBody"></div>
        <button id="approveBtn">موافق</button>
        <button id="rejectBtn">رفض</button>
        <input type="text" id="rejectMessage" placeholder="أضف سبب الرفض" style="width:100%;margin-top:5px;"/>
    </div>
</div>

<script>
const userGrid = document.getElementById('userGrid');
let users = <?php echo json_encode($dataList, JSON_UNESCAPED_UNICODE); ?>;
let currentUUID = null;

function renderUsers(){
    userGrid.innerHTML = '';
    users.forEach(u=>{
        const div = document.createElement('div');
        div.className='user-box';
        div.onclick = ()=>showModal(u.uuid);
        div.innerHTML = `<div class="status ${u.active?'active':'inactive'}"></div>
                        <strong>${u.firstName} ${u.lastName}</strong><br>
                        آخر صفحة: ${u.lastPage}`;
        userGrid.appendChild(div);
    });
}

function showModal(uuid){
    currentUUID = uuid;
    const user = users.find(u=>u.uuid===uuid);
    const body = document.getElementById('modalBody');
    body.innerHTML='';
    for(const key in user){
        if(key==='uuid') continue;
        const pre = document.createElement('pre');
        pre.textContent = key+': '+JSON.stringify(user[key],null,2);
        body.appendChild(pre);
    }
    document.getElementById('modal').style.display='flex';
}

function closeModal(e){
    if(e.target.id==='modal' || e.target.classList.contains('close-btn')) document.getElementById('modal').style.display='none';
}

// موافقة المستخدم
document.getElementById('approveBtn').addEventListener('click', ()=>{
    if(!currentUUID) return;
    fetch(`http://localhost:8000/admin-action.php`, {
        method:'POST',
        headers:{'Content-Type':'application/json'},
        body: JSON.stringify({uuid: currentUUID, status:'approved'})
    });
});

// رفض المستخدم
document.getElementById('rejectBtn').addEventListener('click', ()=>{
    if(!currentUUID) return;
    const msg = document.getElementById('rejectMessage').value.trim();
    fetch(`http://localhost:8000/admin-action.php`, {
        method:'POST',
        headers:{'Content-Type':'application/json'},
        body: JSON.stringify({uuid: currentUUID, status:'rejected', message:msg})
    });
});

// تحديث البيانات كل 2 ثواني
setInterval(()=>{
    fetch('http://localhost:8000/fetch-users.php')
    .then(res=>res.json())
    .then(json=>{ users=json; renderUsers(); });
},2000);

renderUsers();
</script>
</body>
</html>
