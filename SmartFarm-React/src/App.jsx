import React, { useState } from "react";
import { Routes, Route, NavLink, Navigate, useNavigate } from "react-router-dom";
import {
  Activity, AlertTriangle, BarChart3, Bell, CalendarDays, ChevronDown,
  ClipboardList, FileText, Home, Leaf, LogOut, Menu, Monitor, Search,
  Settings, Sprout, Tractor, UserRound, X, Brain, Bug, Wheat,
  ArrowUpRight, Droplets, ThermometerSun, ShieldCheck, LockKeyhole, Mail
} from "lucide-react";

const menu = [
  ["Dashboard", "/", Home],
  ["Tanaman", "/tanaman", Sprout],
  ["Lahan", "/lahan", Tractor],
  ["Jadwal", "/jadwal", CalendarDays],
  ["Monitoring", "/monitoring", Monitor],
  ["Deteksi Penyakit AI", "/deteksi", Brain],
  ["Hama & Penyakit", "/hama", Bug],
  ["Riwayat", "/riwayat", ClipboardList],
  ["Panen", "/panen", Wheat],
  ["Laporan", "/laporan", FileText],
];

function Logo() {
  return <div className="logo"><div className="logo-icon"><Tractor size={22}/></div><div><strong>SmartFarm</strong><small>Agri System</small></div></div>;
}

function AuthCard({ type }) {
  const nav = useNavigate();
  const [show, setShow] = useState(false);
  const [form, setForm] = useState({});
  const isLogin = type === "login";
  const isForgot = type === "forgot";

  const submit = e => {
    e.preventDefault();
    if (isForgot) {
      alert("Link reset password berhasil dikirim (demo).");
      nav("/login");
      return;
    }
    localStorage.setItem("smartfarm-user", form.email || form.name || "user");
    nav("/");
  };

  return <div className="auth-page">
    <div className="auth-card">
      <div className="auth-logo"><div className="logo-icon big"><Tractor size={28}/></div><h1>SmartFarm</h1>
        <p>{isLogin ? "Sistem Manajemen Pertanian Modern" : isForgot ? "Masukkan email untuk reset password." : "Kelola sistem pertanian modern dengan mudah."}</p>
      </div>
      <form onSubmit={submit}>
        {!isLogin && !isForgot && <label>Nama Lengkap<div className="input"><UserRound size={17}/><input required placeholder="Nama Anda" onChange={e=>setForm({...form,name:e.target.value})}/></div></label>}
        <label>Email<div className="input"><Mail size={17}/><input required type="email" placeholder="nama@email.com" onChange={e=>setForm({...form,email:e.target.value})}/></div></label>
        {!isForgot && <label>Password<div className="input"><LockKeyhole size={17}/><input required type={show?"text":"password"} placeholder="••••••••" onChange={e=>setForm({...form,password:e.target.value})}/><button type="button" className="eye" onClick={()=>setShow(!show)}>{show?"Sembunyikan":"Lihat"}</button></div></label>}
        {!isLogin && !isForgot && <label>Konfirmasi Password<div className="input"><LockKeyhole size={17}/><input required type="password" placeholder="••••••••"/></div></label>}
        {isLogin && <div className="form-row"><label className="check"><input type="checkbox"/> Ingat Saya</label><button type="button" className="link" onClick={()=>nav("/forgot-password")}>Lupa Password?</button></div>}
        <button className="primary-btn">{isLogin ? "Login" : isForgot ? "Kirim Link Reset" : "Register"}</button>
      </form>
      <div className="auth-bottom">
        {isLogin ? <>Belum punya akun? <button onClick={()=>nav("/register")}>Register</button></> :
         isForgot ? <><button onClick={()=>nav("/login")}>← Kembali ke Login</button></> :
         <>Sudah punya akun? <button onClick={()=>nav("/login")}>Login</button></>}
      </div>
    </div>
  </div>;
}

function Layout({children}) {
  const [side, setSide] = useState(false);
  const [profile, setProfile] = useState(false);
  const nav = useNavigate();

  const logout = () => { localStorage.removeItem("smartfarm-user"); nav("/login"); };

  return <div className="layout">
    <aside className={side ? "sidebar show" : "sidebar"}>
      <div className="side-top"><Logo/><button className="close mobile" onClick={()=>setSide(false)}><X/></button></div>
      <div className="section-title">MANAJEMEN PERTANIAN</div>
      <nav>{menu.map(([name,path,Icon]) => <NavLink key={path} to={path} end={path==="/"} onClick={()=>setSide(false)}><Icon size={18}/><span>{name}</span></NavLink>)}</nav>
      <div className="side-bottom">
        <NavLink to="/pengaturan"><Settings size={18}/> Pengaturan / Profil</NavLink>
        <button onClick={logout}><LogOut size={18}/> Logout</button>
      </div>
    </aside>
    <main className="main">
      <header>
        <button className="menu-btn mobile" onClick={()=>setSide(true)}><Menu/></button>
        <div className="search"><Search size={19}/><input placeholder="Cari lahan, tanaman, sensor..."/></div>
        <div className="header-right"><button className="bell"><Bell size={20}/><i/></button>
          <button className="profile" onClick={()=>setProfile(!profile)}><div className="avatar">A</div><div><b>Farm Manager</b><small>North Sector</small></div><ChevronDown size={16}/></button>
          {profile && <div className="profile-menu"><button onClick={()=>nav("/pengaturan")}>Profil & Pengaturan</button><button onClick={logout}>Logout</button></div>}
        </div>
      </header>
      <div className="content">{children}</div>
    </main>
  </div>;
}

function Dashboard() {
  const [period, setPeriod] = useState("Minggu");
  const stats = [
    ["TOTAL TANAMAN","12,450","+5.2% vs bulan lalu",Sprout],
    ["TOTAL LAHAN AKTIF","24","4 Sektor Aktif • 96% Utilisasi",Tractor],
    ["BUTUH TINDAKAN","14 /2","Tindakan Segera • Sektor A & D",AlertTriangle],
    ["ESTIMASI PANEN","8.5 Ton","+12% Siklus panen ini",Wheat]
  ];
  return <Layout><div className="page-title"><div><span>OPERASIONAL PERTANIAN • REALTIME TELEMETRI</span><h1>Dashboard Utama</h1><p>Ringkasan operasional dan kesehatan pertanian SmartFarm hari ini.</p></div><button className="green-btn"><ArrowUpRight size={17}/> Data Baru</button></div>
    <section className="stats">{stats.map(([label,value,note,Icon],i)=><div className="stat" key={label}><div className="stat-head"><span>{label}</span><div className={"stat-icon "+(i===2?"red":"")}><Icon size={20}/></div></div><div className={"stat-value "+(i===2?"red-text":"")}>{value}</div><div className="stat-note">{note}</div></div>)}</section>
    <section className="grid-main">
      <div className="panel chart-panel"><div className="panel-head"><div><span>METRIK AGRIKULTUR</span><h2>Perkembangan Pertumbuhan Tanaman</h2></div><div className="tabs">{["Minggu","Bulan","Siklus"].map(x=><button className={period===x?"active":""} onClick={()=>setPeriod(x)} key={x}>{x}</button>)}</div></div>
        <div className="chart"><div className="y"><span>450</span><span>400</span><span>350</span><span>300</span><span>250</span><span>200</span><span>150</span><span>100</span></div><div className="chart-area"><svg viewBox="0 0 700 250" preserveAspectRatio="none"><polyline points="0,205 115,165 230,115 345,70 460,42 575,20 700,0" fill="none" stroke="currentColor" strokeWidth="3"/><polyline points="0,210 115,178 230,130 345,90 460,60 575,42 700,15" fill="none" stroke="currentColor" strokeWidth="2" strokeDasharray="6 6" opacity=".4"/>{[[0,205],[115,165],[230,115],[345,70],[460,42],[575,20],[700,0]].map(([x,y])=><circle key={x} cx={x} cy={y} r="5" fill="currentColor"/>)}</svg><div className="x"><span>Sen</span><span>Sel</span><span>Rab</span><span>Kam</span><span>Jum</span><span>Sab</span><span>Min</span></div></div></div>
      </div>
      <div className="panel health"><div className="panel-head"><div><h2>🤖 AI Plant Health</h2><span className="live">Aktif 24/7</span></div></div><div className="health-score"><small>SKOR KESEHATAN TOTAL</small><strong>92%</strong><b>Status: Prima</b><span>12,306 tanaman sehat teridentifikasi</span></div><div className="alert-list"><div><b>Bercak Daun Bakteri</b><span>Sektor A • 44 Tanaman</span></div><div><b>Kekurangan Nitrogen</b><span>Sektor D • 18 Tanaman</span></div><div><b>Risiko Kekeringan</b><span>Sektor B • 9 Tanaman</span></div></div></div>
    </section>
    <section className="panel table-panel"><div className="panel-head"><div><span>KOMODITAS & LAHAN</span><h2>Produksi & Distribusi Hasil Panen</h2></div><button className="outline-btn">Lihat Semua</button></div><div className="table-wrap"><table><thead><tr><th>Komoditas</th><th>Sektor</th><th>Luas</th><th>Status</th><th>Estimasi</th></tr></thead><tbody>{[["Padi","A","8 Ha","Sehat","3.2 Ton"],["Jagung","B","6 Ha","Sehat","2.1 Ton"],["Cabai","C","4 Ha","Perlu Perhatian","1.4 Ton"],["Kedelai","D","6 Ha","Sehat","1.8 Ton"]].map(r=><tr key={r[0]}>{r.map((c,i)=><td key={i}>{c}</td>)}</tr>)}</tbody></table></div></section>
  </Layout>;
}

function SimplePage({title, icon:Icon, desc}) {
 return <Layout><div className="page-title"><div><span>SMARTFARM</span><h1>{title}</h1><p>{desc}</p></div><button className="green-btn"><Plus size={17}/> Tambah Data</button></div><div className="cards"><div className="panel empty"><Icon size={45}/><h2>{title}</h2><p>Halaman ini siap digunakan dan bisa dihubungkan ke API/backend React Anda.</p><button className="green-btn">Mulai Kelola</button></div></div></Layout>;
}

function Protected({children}) {
 return localStorage.getItem("smartfarm-user") ? children : <Navigate to="/login" replace/>;
}

export default function App() {
 return <Routes>
   <Route path="/login" element={<AuthCard type="login"/>}/>
   <Route path="/register" element={<AuthCard type="register"/>}/>
   <Route path="/forgot-password" element={<AuthCard type="forgot"/>}/>
   <Route path="/" element={<Protected><Dashboard/></Protected>}/>
   {menu.slice(1).map(([name,path,Icon])=><Route key={path} path={path} element={<Protected><SimplePage title={name} icon={Icon} desc={"Kelola dan pantau data "+name.toLowerCase()+" SmartFarm."}/></Protected>}/>)}
   <Route path="/pengaturan" element={<Protected><SimplePage title="Pengaturan / Profil" icon={Settings} desc="Kelola profil dan pengaturan sistem." /></Protected>}/>
   <Route path="*" element={<Navigate to="/" replace/>}/>
 </Routes>;
}