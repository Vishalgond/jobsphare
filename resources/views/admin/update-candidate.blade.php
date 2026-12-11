@extends('master.master-admin')
@section('admin-main')
    <!-- ===== JobSphere: Simple Edit User Form (sirf <main> ke andar paste karein) =====
     Zaroori: Bootstrap 5 CSS pehle se load ho. Bootstrap JS ki zarurat nahi. -->
<style>
@import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');
.ef{--ef-offset:110px; /* apne header ki height ke hisaab se badlein */
  --navy:#0E1A4B;--teal:#0B7F73;--teal-lt:#2FA595;--orange:#F28C28;--red:#C23B4A;--ink:#1B2447;--mute:#6B7390;--line:#E8EFF1;--tint:#F4F9F9;
  font-family:'Plus Jakarta Sans',system-ui,sans-serif;color:var(--ink);font-size:.92rem}
.ef .ic{width:16px;height:16px;fill:none;stroke:currentColor;stroke-width:2;stroke-linecap:round;stroke-linejoin:round;flex:none}

.ef-stage{min-height:calc(100vh - var(--ef-offset));display:flex;align-items:center;justify-content:center;padding:16px 0}
.ef-card{width:100%;max-width:600px;background:#fff;border:1px solid var(--line);border-radius:20px;overflow:hidden;
  box-shadow:0 2px 4px rgba(14,26,75,.04),0 26px 50px -26px rgba(14,26,75,.35)}
.ef-bar{height:5px;background:linear-gradient(90deg,var(--navy),var(--teal) 55%,var(--orange))}
.ef-body{padding:26px 30px 8px}
.ef-h{font-weight:800;font-size:1.35rem;color:var(--navy);letter-spacing:-.01em;margin:0}
.ef-sub{color:var(--mute);margin:2px 0 22px;font-size:.86rem}

.ef .el{font-weight:600;font-size:.82rem;color:var(--navy);margin-bottom:6px;display:block}
.ef .req{color:var(--orange)}
.ef-in{position:relative}
.ef-in > .ic{position:absolute;left:14px;top:50%;transform:translateY(-50%);color:#9aa3bd;pointer-events:none;transition:color .15s}
.ef-in:focus-within > .ic{color:var(--teal)}
.ef .form-control,.ef .form-select{border:1px solid var(--line);border-radius:12px;padding:.66rem .95rem .66rem 41px;font-size:.92rem;color:var(--ink);background-color:#fff}
.ef .form-control::placeholder{color:#a3abc2}
.ef .form-control:focus,.ef .form-select:focus{border-color:var(--teal-lt);box-shadow:0 0 0 4px rgba(47,165,149,.16)}
.ef .was-validated .form-control:invalid{border-color:var(--red);background-image:none}
.ef .was-validated .form-control:valid{border-color:var(--teal-lt);background-image:none}
.ef .invalid-feedback{color:var(--red);font-size:.78rem;margin-top:5px}
.ef .was-validated .ef-in:has(:invalid) ~ .invalid-feedback{display:block}

.ef-seg{display:flex;gap:2px;background:#EEF4F5;border-radius:50rem;padding:4px}
.ef-opt{flex:1;display:inline-flex;justify-content:center;align-items:center;gap:7px;padding:8px 10px;border-radius:50rem;font-weight:600;font-size:.84rem;color:var(--mute);cursor:pointer;transition:.15s;margin:0}
.ef-opt i{width:8px;height:8px;border-radius:50%;background:var(--teal-lt)}.ef-opt i.o{background:var(--orange)}.ef-opt i.r{background:var(--red)}
.btn-check:checked + .ef-opt{background:#fff;color:var(--navy);box-shadow:0 2px 8px -2px rgba(14,26,75,.25)}
.btn-check:focus-visible + .ef-opt{outline:2px solid var(--teal-lt);outline-offset:1px}

.ef-foot{display:flex;justify-content:flex-end;align-items:center;gap:10px;padding:18px 30px;margin-top:18px;border-top:1px solid var(--line);background:var(--tint)}
.ef-btn{display:inline-flex;align-items:center;gap:8px;border-radius:50rem;font-weight:600;padding:9px 22px;border:1.5px solid transparent;font-size:.88rem;text-decoration:none;transition:.15s}
.ef-btn.save{background:var(--orange);color:#fff;box-shadow:0 10px 20px -10px rgba(242,140,40,.9)}
.ef-btn.save:hover{background:#e07d1a;color:#fff;transform:translateY(-1px)}
.ef-btn.out{background:#fff;border-color:var(--line);color:var(--navy)}.ef-btn.out:hover{border-color:var(--teal-lt);color:var(--teal)}
.ef-ok{display:flex;align-items:center;gap:10px;background:rgba(11,127,115,.12);color:var(--teal);font-weight:600;border-radius:12px;padding:10px 14px;margin:0 30px 14px}
.ef-ok[hidden]{display:none}
@media(max-width:575px){.ef-body{padding:22px 20px 4px}.ef-foot{padding:16px 20px}.ef-ok{margin:0 20px 14px}}
@media(prefers-reduced-motion:reduce){.ef *{transition:none!important}}
</style>

<svg width="0" height="0" style="position:absolute" aria-hidden="true">
  <symbol id="ef-user" viewBox="0 0 24 24"><path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2"/><circle cx="12" cy="7" r="4"/></symbol>
  <symbol id="ef-mail" viewBox="0 0 24 24"><path d="M4 4h16a2 2 0 012 2v12a2 2 0 01-2 2H4a2 2 0 01-2-2V6a2 2 0 012-2z"/><path d="M22 6l-10 7L2 6"/></symbol>
  <symbol id="ef-phone" viewBox="0 0 24 24"><path d="M22 16.9v3a2 2 0 01-2.2 2 19.8 19.8 0 01-8.6-3.1 19.5 19.5 0 01-6-6A19.8 19.8 0 012.1 4.2 2 2 0 014.1 2h3a2 2 0 012 1.7c.1 1 .4 1.9.7 2.8a2 2 0 01-.5 2.1L8.1 9.9a16 16 0 006 6l1.3-1.2a2 2 0 012.1-.4c.9.3 1.8.6 2.8.7a2 2 0 011.7 2z"/></symbol>
  <symbol id="ef-pin" viewBox="0 0 24 24"><path d="M21 10c0 7-9 13-9 13S3 17 3 10a9 9 0 0118 0z"/><circle cx="12" cy="10" r="3"/></symbol>
  <symbol id="ef-shield" viewBox="0 0 24 24"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></symbol>
  <symbol id="ef-ok" viewBox="0 0 24 24"><path d="M22 11.1V12a10 10 0 11-5.9-9.1"/><path d="M22 4L12 14l-3-3"/></symbol>
</svg>
<div class="ef container-fluid" id="ef">
    @session('message')
      <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{$value}}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
      </div>
      @endsession
 <div class="ef-stage">
  <form class="ef-card" action="{{route('edit.user',$data->id)}}" method="post">
    <div class="ef-bar"></div>
    <div class="ef-body">
      <h1 class="ef-h">Edit user</h1>
      <p class="ef-sub">User ki details update karke Save karein.</p>

      <div class="row g-3">
        <div class="col-12">
          <label class="el" for="eName">Full name <span class="req">*</span></label>
          <div class="ef-in"><svg class="ic"><use href="#ef-user"/></svg>
            <input type="text" class="form-control" id="eName" name="name" value="{{$data->name}}" required minlength="2" placeholder="Full name"></div>
          <div class="invalid-feedback">Please enter the full name.</div>
        </div>
        <div class="col-12">
          <label class="el" for="eMail">Email <span class="req">*</span></label>
          <div class="ef-in"><svg class="ic"><use href="#ef-mail"/></svg>
            <input type="text" class="form-control" id="eMail" name="email" value="{{$data->email}}" placeholder="name@company.com"></div>
          <div class="invalid-feedback">Enter a valid email address.</div>
        </div>
        <div class="col-sm-12">
          <label class="el" for="ePhone">Phone</label>
          <div class="ef-in"><svg class="ic"><use href="#ef-phone"/></svg>
            <input type="text" class="form-control" id="ePhone" name="mobile" value="{{$data->mobile}}" placeholder="+91 00000 00000"></div>
          <div class="invalid-feedback">Enter 10–15 digits.</div>
        </div>
        <div class="col-12">
          <label class="el" for="eRole">Role <span class="req">*</span></label>
          <div class="ef-in"><svg class="ic"><use href="#ef-shield"/></svg>
            <select class="form-select" id="eRole" name="role" required>
              <option value="admin" {{$data->role=='admin'?'selected':''}}>Admin</option>
              <option value="recruiter" {{$data->role=='recruiter'?'selected':''}}>Recruiter</option>
              <option value="user" {{$data->role=='user'?'selected':''}}>User</option>
            </select>
        </div>
        </div>
        <div class="col-12">
          <span class="el">Status</span>
          <div class="ef-seg" role="radiogroup" aria-label="Status">
            <input type="radio" class="btn-check" name="status" id="sA" value="active" {{$data->status =='active'?'checked':''}}><label class="ef-opt" for="sA"><i></i>Active</label>
            <input type="radio" class="btn-check" name="status" id="sP" value="pending" {{$data->status =='pending'?'checked':''}}><label class="ef-opt" for="sP"><i class="o"></i>Pending</label>
            <input type="radio" class="btn-check" name="status" id="sB" value="block" {{$data->status =='block'?'checked':''}}><label class="ef-opt" for="sB"><i class="r"></i>Blocked</label>
          </div>
        </div>
      </div>
    </div>

    <div class="ef-foot">
      <a href="{{route('candidate')}}" class="ef-btn out">Back</a>
      <button type="submit" class="ef-btn save"><svg class="ic"><use href="#ef-ok"/></svg>Save changes</button>
    </div>
    <div class="ef-ok" id="efOk" hidden role="status"><svg class="ic"><use href="#ef-ok"/></svg><span>Changes saved.</span></div>
  </form>
 </div>
</div>

<script>
(function(){
  var f=document.getElementById('efForm'),ok=document.getElementById('efOk');
  f.addEventListener('input',function(){ ok.hidden=true; });
  // Demo submit. Real project me e.preventDefault() hata dein ya fetch/AJAX se bhejein.
  f.addEventListener('submit',function(e){
    e.preventDefault();
    if(!f.checkValidity()){ f.classList.add('was-validated'); var b=f.querySelector(':invalid'); if(b) b.focus(); return; }
    ok.hidden=false;
  });
})();
</script>
<!-- ===== /JobSphere: Simple Edit User Form ===== -->
@endsection