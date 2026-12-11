@extends('master.master-admin')
@section('admin-main')

<!-- ===== JobSphere: User Listing v2 (sirf <main> ke andar paste karein) =====
     Zaroori: Bootstrap 5 CSS pehle se load hona chahiye. Bootstrap JS ki zarurat nahi. -->
<style>
@import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');
.ju{--navy:#0E1A4B;--teal:#0B7F73;--teal-lt:#2FA595;--orange:#F28C28;--red:#C23B4A;--ink:#1B2447;--mute:#6B7390;--line:#E8EFF1;--tint:#F4F9F9;
  font-family:'Plus Jakarta Sans',system-ui,sans-serif;color:var(--ink);font-size:.92rem}
.ju .ic{width:16px;height:16px;fill:none;stroke:currentColor;stroke-width:2;stroke-linecap:round;stroke-linejoin:round;flex:none}
.ju-card{background:#fff;border:1px solid var(--line);border-radius:18px;box-shadow:0 1px 2px rgba(14,26,75,.04),0 14px 34px -20px rgba(14,26,75,.28)}

/* Heading */
.ju-h{font-weight:800;font-size:1.65rem;color:var(--navy);letter-spacing:-.02em;margin:0;line-height:1.15}
.ju-sub{color:var(--mute)}
.ju-btn{display:inline-flex;align-items:center;gap:8px;border-radius:50rem;font-weight:600;padding:9px 18px;border:1.5px solid transparent;font-size:.88rem}
.ju-btn.add{background:var(--orange);color:#fff}.ju-btn.add:hover{background:#e07d1a;color:#fff}
.ju-btn.out{background:#fff;border-color:var(--line);color:var(--navy)}.ju-btn.out:hover{border-color:var(--teal-lt);color:var(--teal)}

/* Stats */
.ju-stats{display:grid;grid-template-columns:repeat(4,1fr)}
.ju-stats .cell{display:flex;gap:14px;align-items:center;padding:20px 24px}
.ju-stats .cell + .cell{border-left:1px solid var(--line)}
.bub{width:46px;height:46px;border-radius:15px 15px 15px 4px;display:grid;place-items:center;flex:none}
.bub .ic{width:21px;height:21px}
.b1{background:rgba(14,26,75,.09);color:var(--navy)}.b2{background:rgba(11,127,115,.12);color:var(--teal)}
.b3{background:rgba(242,140,40,.16);color:#b3620d}.b4{background:rgba(194,59,74,.12);color:var(--red)}
.ju-stats .n{font-weight:800;font-size:1.5rem;color:var(--navy);line-height:1}
.ju-stats .l{color:var(--mute);font-size:.82rem;margin-top:5px}
.ju-stats .d{font-size:.72rem;font-weight:700;color:var(--teal);background:rgba(11,127,115,.1);border-radius:50rem;padding:2px 8px;margin-left:8px;vertical-align:middle}
@media(max-width:767px){
  .ju-stats{grid-template-columns:repeat(2,1fr)}
  .ju-stats .cell + .cell{border-left:0}
  .ju-stats .cell:nth-child(even){border-left:1px solid var(--line)}
  .ju-stats .cell:nth-child(n+3){border-top:1px solid var(--line)}
}

/* Toolbar */
.ju-tools{display:flex;flex-wrap:wrap;gap:12px;align-items:center;justify-content:space-between;padding:16px 20px}
.ju-seg{display:inline-flex;flex-wrap:wrap;gap:2px;background:#EEF4F5;border-radius:50rem;padding:4px}
.ju-seg button{border:0;background:transparent;border-radius:50rem;padding:6px 14px;font-weight:600;color:var(--mute);font-size:.84rem;display:inline-flex;gap:7px;align-items:center;transition:.15s}
.ju-seg button b{font-weight:700;font-size:.72rem;background:rgba(14,26,75,.08);border-radius:50rem;padding:1px 8px}
.ju-seg button.on{background:#fff;color:var(--navy);box-shadow:0 2px 8px -2px rgba(14,26,75,.25)}
.ju-seg button.on b{background:var(--navy);color:#fff}
.ju-find{position:relative}
.ju-find .ic{position:absolute;left:14px;top:50%;transform:translateY(-50%);color:var(--mute)}
.ju .ju-find input{padding:9px 14px 9px 38px;min-width:240px}
.ju .ju-find input,.ju .ju-sel{border-radius:50rem;border:1px solid var(--line);font-size:.88rem}
.ju .form-control:focus,.ju .form-select:focus{border-color:var(--teal-lt);box-shadow:0 0 0 3px rgba(47,165,149,.2)}
.ju .form-check-input:checked{background-color:var(--teal);border-color:var(--teal)}
.ju .form-check-input:focus{box-shadow:0 0 0 3px rgba(47,165,149,.25);border-color:var(--teal-lt)}

/* Table */
.ju .ju-table{--bs-table-bg:transparent;--bs-table-hover-bg:transparent;--bs-table-color:var(--ink);margin:0;min-width:940px}
.ju .ju-table > thead > tr > th{background:var(--tint);border-top:1px solid var(--line);border-bottom:1px solid var(--line);box-shadow:none;color:var(--mute);font-weight:600;font-size:.78rem;padding:11px 16px;white-space:nowrap}
.ju .ju-table > tbody > tr > td{background:#fff;border-bottom:1px solid var(--line);box-shadow:none;padding:14px 16px;vertical-align:middle;transition:background .15s}
.ju .ju-table > tbody > tr:last-child > td{border-bottom:0}
.ju .ju-table > tbody > tr:hover > td{background:var(--tint)}
.ju .ju-table > tbody > tr > td:first-child{box-shadow:inset 3px 0 0 transparent}
.ju .ju-table > tbody > tr:hover > td:first-child{box-shadow:inset 3px 0 0 var(--teal-lt)}
.ju .ju-table > tbody > tr.sel > td{background:#EAF6F4}
.ju .ju-table > tbody > tr.sel > td:first-child{box-shadow:inset 3px 0 0 var(--teal)}

.ju-ava{position:relative;width:42px;height:42px;border-radius:14px 14px 14px 4px;display:grid;place-items:center;color:#fff;font-weight:700;font-size:.88rem;flex:none}
.ju-ava i{position:absolute;right:-4px;bottom:-4px;width:13px;height:13px;border-radius:50%;border:2.5px solid #fff;background:var(--teal-lt)}
.ju-ava i.p{background:var(--orange)}.ju-ava i.b{background:var(--red)}
.a1{background:var(--navy)}.a2{background:var(--teal)}.a3{background:linear-gradient(135deg,var(--teal-lt),var(--navy))}.a4{background:#d97a1c}
.ju-name{font-weight:700;color:var(--navy)}
.ju-mail{font-size:.8rem;color:var(--mute)}

.ju-role{display:inline-block;font-weight:600;font-size:.78rem;border-radius:8px;padding:4px 10px}
.r1{background:rgba(14,26,75,.09);color:var(--navy)}.r2{background:rgba(11,127,115,.12);color:var(--teal)}.r3{background:rgba(107,115,144,.15);color:#4b5578}
.ju-pill{display:inline-flex;align-items:center;gap:7px;font-weight:600;font-size:.78rem;border-radius:50rem;padding:5px 12px}
.ju-pill::before{content:"";width:7px;height:7px;border-radius:50%;background:currentColor}
.p1{background:rgba(11,127,115,.12);color:var(--teal)}.p2{background:rgba(242,140,40,.16);color:#b3620d}.p3{background:rgba(194,59,74,.12);color:var(--red)}

.ju-prog{display:flex;align-items:center;gap:10px}
.ju-prog .progress{width:82px;height:6px;background:#E4EEEE;border-radius:50rem}
.ju-prog .progress-bar{background:var(--teal);border-radius:50rem}
.ju-prog .progress-bar.lo{background:var(--orange)}
.ju-prog span{font-weight:700;font-size:.8rem;color:var(--navy);min-width:36px}
.ju-when{font-weight:600;color:var(--ink)}.ju-when + div{font-size:.78rem;color:var(--mute)}

.ju-act{width:34px;height:34px;border:0;background:transparent;border-radius:10px;color:var(--mute);display:inline-grid;place-items:center;padding:0;transition:.15s}
.ju-act:hover,.ju-act:focus-visible{background:rgba(11,127,115,.12);color:var(--teal)}
.ju-act.del:hover,.ju-act.del:focus-visible{background:rgba(194,59,74,.12);color:var(--red)}

.ju-foot{display:flex;flex-wrap:wrap;gap:12px;justify-content:space-between;align-items:center;padding:14px 20px;border-top:1px solid var(--line)}
.ju .page-link{color:var(--navy);border:0;border-radius:10px!important;margin:0 2px;font-weight:600}
.ju .page-item.active .page-link{background:var(--navy);color:#fff}
.ju .page-item.disabled .page-link{background:transparent;color:#aab2c8}
.ju-empty{display:none;text-align:center;color:var(--mute);padding:34px 10px}

/* Floating bulk bar */
.ju-bulk{position:fixed;left:50%;bottom:26px;z-index:1050;display:flex;align-items:center;gap:6px;background:var(--navy);color:#fff;border-radius:50rem;padding:8px 10px 8px 22px;box-shadow:0 22px 44px -14px rgba(14,26,75,.6);transform:translate(-50%,26px);opacity:0;pointer-events:none;transition:transform .25s,opacity .25s;white-space:nowrap}
.ju-bulk.show{transform:translate(-50%,0);opacity:1;pointer-events:auto}
.ju-bulk span{font-weight:600;margin-right:10px}
.ju-bulk button{border:0;border-radius:50rem;padding:7px 14px;font-weight:600;font-size:.82rem;display:inline-flex;gap:6px;align-items:center;background:rgba(255,255,255,.12);color:#fff}
.ju-bulk button:hover{background:rgba(255,255,255,.24)}
.ju-bulk .go{background:var(--teal-lt)}.ju-bulk .no{background:var(--red)}.ju-bulk .x{background:transparent;padding:7px}
@media(prefers-reduced-motion:reduce){.ju *{transition:none!important}}
</style>

<!-- Icons (ek baar define, baar-baar use) -->
<svg width="0" height="0" style="position:absolute" aria-hidden="true">
  <symbol id="ju-users" viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 00-3-3.9M16 3.1a4 4 0 010 7.8"/></symbol>
  <symbol id="ju-ok" viewBox="0 0 24 24"><path d="M22 11.1V12a10 10 0 11-5.9-9.1"/><path d="M22 4L12 14l-3-3"/></symbol>
  <symbol id="ju-clock" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></symbol>
  <symbol id="ju-ban" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path d="M4.9 4.9l14.2 14.2"/></symbol>
  <symbol id="ju-search" viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="M21 21l-4.3-4.3"/></symbol>
  <symbol id="ju-plus" viewBox="0 0 24 24"><path d="M12 5v14M5 12h14"/></symbol>
  <symbol id="ju-dl" viewBox="0 0 24 24"><path d="M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4M7 10l5 5 5-5M12 15V3"/></symbol>
  <symbol id="ju-eye" viewBox="0 0 24 24"><path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7S1 12 1 12z"/><circle cx="12" cy="12" r="3"/></symbol>
  <symbol id="ju-edit" viewBox="0 0 24 24"><path d="M12 20h9M16.5 3.5a2.1 2.1 0 013 3L7 19l-4 1 1-4z"/></symbol>
  <symbol id="ju-trash" viewBox="0 0 24 24"><path d="M3 6h18M8 6V4h8v2M6 6l1 14h10l1-14"/></symbol>
  <symbol id="ju-x" viewBox="0 0 24 24"><path d="M18 6L6 18M6 6l12 12"/></symbol>
</svg>

<div class="ju container-fluid py-3" id="ju">

  <!-- Heading -->
  <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
    <div>
      <h1 class="ju-h">Users</h1>
      <svg width="86" height="12" viewBox="0 0 86 12" aria-hidden="true"><defs><linearGradient id="juG"><stop offset="0" stop-color="#F28C28"/><stop offset="1" stop-color="#2FA595"/></linearGradient></defs><path d="M2 10C22 1 56 0 84 6" fill="none" stroke="url(#juG)" stroke-width="3" stroke-linecap="round"/></svg>
      <div class="ju-sub mt-1">Manage recruiters, job seekers and admins in one place.</div>
    </div>
    <div class="d-flex gap-2">
      <button type="button" class="ju-btn out"><svg class="ic"><use href="#ju-dl"/></svg>Export</button>
      <button type="button" class="ju-btn add"><svg class="ic"><use href="#ju-plus"/></svg>Add user</button>
    </div>
  </div>

  <!-- Stats -->
  <div class="ju-card ju-stats mb-4">
    <div class="cell"><div class="bub b1"><svg class="ic"><use href="#ju-users"/></svg></div><div><div class="n">1,248<span class="d">+34</span></div><div class="l">Total users</div></div></div>
    <div class="cell"><div class="bub b2"><svg class="ic"><use href="#ju-ok"/></svg></div><div><div class="n">1,102</div><div class="l">Active</div></div></div>
    <div class="cell"><div class="bub b3"><svg class="ic"><use href="#ju-clock"/></svg></div><div><div class="n">96</div><div class="l">Awaiting approval</div></div></div>
    <div class="cell"><div class="bub b4"><svg class="ic"><use href="#ju-ban"/></svg></div><div><div class="n">50</div><div class="l">Blocked</div></div></div>
  </div>

  <!-- Table card -->
  <div class="ju-card overflow-hidden">
    <div class="ju-tools">
      <div class="ju-seg" role="group" aria-label="Filter by status">
        <button type="button" class="on" data-f="">All <b>1,248</b></button>
        <button type="button" data-f="active">Active <b>1,102</b></button>
        <button type="button" data-f="pending">Pending <b>96</b></button>
        <button type="button" data-f="blocked">Blocked <b>50</b></button>
      </div>
      <div class="d-flex flex-wrap gap-2">
        <div class="ju-find"><svg class="ic"><use href="#ju-search"/></svg>
          <input id="juQ" type="search" class="form-control" placeholder="Search name or email" aria-label="Search users"></div>
        <select id="juRole" class="form-select ju-sel w-auto" aria-label="Filter by role">
          <option value="">All roles</option><option value="admin">Admin</option><option value="recruiter">Recruiter</option><option value="seeker">Job Seeker</option>
        </select>
      </div>
    </div>

    <div class="table-responsive">
      @session('message')
      <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{$value}}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
      </div>
      @endsession
      <table class="table ju-table align-middle" id="juTable">
        <thead>
          <tr>
            <th style="width:48px;padding-left:20px"><input class="form-check-input" type="checkbox" id="juAll" aria-label="Select all"></th>
            <th>User</th><th>Role</th><th>Profile complete</th><th>Status</th><th>Activity</th><th class="text-end pe-4">Actions</th>
          </tr>
        </thead>
        <tbody>
        @foreach ($data as $item)
            <tr data-s="active" data-r="admin">
                <td class="ps-4"><input class="form-check-input ju-chk" type="checkbox" aria-label="Select row"></td>
                <td><div class="d-flex align-items-center gap-3"><div class="ju-ava a1">AS<i></i></div><div><div class="ju-name">{{$item->name}}</div><div class="ju-mail">{{$item->email}}</div></div></div></td>
                <td><span class="ju-role r1">Admin</span></td>
                <td><div class="ju-prog"><div class="progress"><div class="progress-bar" style="width:100%"></div></div><span>100%</span></div></td>
                <td><span class="ju-pill p1">Active</span></td>
                <td><div class="ju-when">2 min ago</div><div>Joined 12 Jan 2026</div></td>
                <td class="text-end text-nowrap pe-3">
                  <button class="ju-act" title="View" aria-label="View">
                    <svg class="ic"><use href="#ju-eye"/></svg>
                  </button>
                  <a href="{{route('edit.user',$item->id)}}" class="ju-act" title="Edit" aria-label="Edit">
                    <svg class="ic"><use href="#ju-edit"/></svg>
                  </a>
                  <a href="{{route('delete.user',$item->id)}}" class="ju-act del" title="Delete" aria-label="Delete">
                    <svg class="ic"><use href="#ju-trash"/></svg>
                  </a>
                </td>
            </tr>
        @endforeach
        </tbody>
      </table>
      <div class="ju-empty" id="juEmpty">No users match these filters. Try clearing the search or status.</div>
    </div>

    <div class="ju-foot">
      <div class="ju-sub">Showing 1–7 of 1,248 users</div>
      <div class="d-flex align-items-center gap-3">
        <select class="form-select form-select-sm ju-sel w-auto" aria-label="Rows per page"><option>10 / page</option><option>25 / page</option><option>50 / page</option></select>
        <ul class="pagination pagination-sm mb-0">
          <li class="page-item disabled"><a class="page-link" href="#">Prev</a></li>
          <li class="page-item active"><a class="page-link" href="#">1</a></li>
          <li class="page-item"><a class="page-link" href="#">2</a></li>
          <li class="page-item"><a class="page-link" href="#">3</a></li>
          <li class="page-item"><a class="page-link" href="#">Next</a></li>
        </ul>
      </div>
    </div>
  </div>

  <!-- Bulk action bar: row select karne par neeche slide hota hai -->
  <div class="ju-bulk" id="juBulk" role="region" aria-label="Bulk actions">
    <span><b id="juCnt">0</b> selected</span>
    <button type="button" class="go"><svg class="ic"><use href="#ju-ok"/></svg>Approve</button>
    <button type="button"><svg class="ic"><use href="#ju-ban"/></svg>Block</button>
    <button type="button" class="no"><svg class="ic"><use href="#ju-trash"/></svg>Delete</button>
    <button type="button" class="x" id="juClear" aria-label="Clear selection"><svg class="ic"><use href="#ju-x"/></svg></button>
  </div>
</div>

<script>
(function(){
  var root=document.getElementById('ju'),
      rows=[].slice.call(root.querySelectorAll('#juTable tbody tr')),
      q=root.querySelector('#juQ'),role=root.querySelector('#juRole'),
      all=root.querySelector('#juAll'),empty=root.querySelector('#juEmpty'),
      bulk=root.querySelector('#juBulk'),cnt=root.querySelector('#juCnt'),
      tabs=[].slice.call(root.querySelectorAll('.ju-seg button')),tab='';

  // Demo filter (client-side). Real project me ise server-side query se replace karein.
  function filter(){
    var t=q.value.toLowerCase(),r=role.value,shown=0;
    rows.forEach(function(tr){
      var ok=tr.textContent.toLowerCase().indexOf(t)>-1&&(!tab||tr.dataset.s===tab)&&(!r||tr.dataset.r===r);
      tr.style.display=ok?'':'none'; if(ok) shown++;
    });
    empty.style.display=shown?'none':'block';
  }
  function sync(){
    var n=0;
    rows.forEach(function(tr){var c=tr.querySelector('.ju-chk').checked; tr.classList.toggle('sel',c); if(c) n++;});
    cnt.textContent=n; bulk.classList.toggle('show',n>0);
    all.checked=n>0&&n===rows.length;
  }
  tabs.forEach(function(b){b.addEventListener('click',function(){
    tabs.forEach(function(x){x.classList.remove('on')}); b.classList.add('on'); tab=b.dataset.f; filter();
  })});
  q.addEventListener('input',filter); role.addEventListener('change',filter);
  all.addEventListener('change',function(){
    rows.forEach(function(tr){ if(tr.style.display!=='none') tr.querySelector('.ju-chk').checked=all.checked; }); sync();
  });
  rows.forEach(function(tr){tr.querySelector('.ju-chk').addEventListener('change',sync)});
  root.querySelector('#juClear').addEventListener('click',function(){
    rows.forEach(function(tr){tr.querySelector('.ju-chk').checked=false}); sync();
  });
})();
</script>
<!-- ===== /JobSphere: User Listing v2 ===== -->
@endsection