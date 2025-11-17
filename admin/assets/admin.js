function showToast(msg,type='info'){
  const id='t'+Date.now();
  document.getElementById('toastContainer').insertAdjacentHTML('beforeend',`
    <div id="${id}" class="toast text-white bg-${type} border-0 mb-2" role="alert">
      <div class="d-flex">
        <div class="toast-body">${msg}</div>
        <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
      </div>
    </div>`);
  const t=new bootstrap.Toast(document.getElementById(id),{delay:4000});t.show();
  document.getElementById(id).addEventListener('hidden.bs.toast',()=>document.getElementById(id)?.remove());
}

document.addEventListener('DOMContentLoaded',()=>{
  const map={
    added:['Recurso creado correctamente','success'],
    updated:['Recurso actualizado correctamente','success'],
    deleted:['Recurso eliminado','danger'],
    userdel:['Usuario eliminado','danger']
  };
  const k=new URLSearchParams(location.search).get('msg');
  if(k&&map[k]) showToast(map[k][0],map[k][1]);
});
