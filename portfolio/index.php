<?php
// index.php
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width,initial-scale=1" />
<title>Carl Andrei — Software Engineer Portfolio</title>
<style>
  :root{
    --beige: #F5F1E3;   /* page background */
    --soft:  #FAF9F3;   /* card surface */
    --sage:  #A3B18A;   /* accents / highlights */
    --forest:#2D6A4F;   /* primary color */
    --muted: #51685c;   /* secondary text */
    --glass-border: rgba(45,106,79,0.08);
    --radius-lg: 20px;
    --radius-md: 12px;
    --container: 1100px;
  }

  /* Reset + base */
  *{box-sizing:border-box}
  html,body{height:100%}
  body{
    margin:0;
    font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial;
    background: var(--beige);
    color: var(--forest);
    -webkit-font-smoothing:antialiased;
    -moz-osx-font-smoothing:grayscale;
    line-height:1.5;
  }

  a{color:inherit}
  .sr-only{position:absolute;width:1px;height:1px;padding:0;margin:-1px;overflow:hidden;clip:rect(0,0,0,0);border:0}

  /* Layout container */
  .site {
    max-width: var(--container);
    margin: 48px auto;
    padding: 0 24px 80px;
  }

  /* NAV */
  .nav {
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:16px;
    margin-bottom: 30px;
  }

  .brand {
    display:flex;
    align-items:center;
    gap:12px;
    font-weight:700;
    font-size:1.05rem;
    color:var(--forest);
  }

  .logo-dot{
    width:34px;height:34px;border-radius:10px;
    background:linear-gradient(135deg,var(--sage),var(--forest));
    box-shadow: 0 6px 18px rgba(45,106,79,0.12);
  }

  .nav-links{
    display:flex;
    gap:12px;
    align-items:center;
  }

  .nav-links a{
    padding:10px 14px;
    border-radius:10px;
    text-decoration:none;
    color:var(--forest);
    font-weight:600;
    border:1px solid transparent;
    transition: all .18s ease;
    opacity:0.92;
  }

  .nav-links a:hover{
    background: var(--forest);
    color: #fff;
    transform: translateY(-2px);
    box-shadow: 0 8px 28px rgba(45,106,79,0.10);
  }

  /* HERO */
  .hero {
    position:relative;
    overflow:visible;
    background: linear-gradient(180deg, rgba(255,255,255,0.85), rgba(255,255,255,0.9));
    border-radius: var(--radius-lg);
    padding: 66px 40px;
    box-shadow: 0 12px 50px rgba(20,20,20,0.06);
    border: 1px solid var(--glass-border);
    margin-bottom: 48px;
    display:flex;
    gap:40px;
    align-items:center;
  }

  .hero-inner{
    max-width: 68%;
  }

  .hero h1{
    font-size:2.6rem;
    line-height:1.02;
    margin:0 0 12px 0;
    color:var(--forest);
    letter-spacing:-0.01em;
  }

  .hero p.lead{
    margin:0;
    color:var(--muted);
    font-size:1.05rem;
    max-width:48rem;
  }

  /* Hero blobs (SVG) */
  .hero-visual{
    flex:1;
    min-width:260px;
    display:flex;
    align-items:center;
    justify-content:center;
    position:relative;
  }

  .blob {
    position:absolute;
    filter: blur(14px) saturate(1.05);
    opacity:0.85;
    transform-origin:center;
  }

  .blob.blob-1{ width:320px; height:320px; left:20px; top:-30px; }
  .blob.blob-2{ width:220px; height:220px; right:6px; top:40px; opacity:0.65; filter: blur(10px); }
  .blob.blob-3{ width:140px; height:140px; right:60px; bottom:-20px; opacity:0.6; filter: blur(8px); }

  /* Section styling (Apple-like spacious sections) */
  section.site-section{
    margin-bottom:48px;
    background: transparent;
  }

  .section-wrap{
    background: linear-gradient(180deg, rgba(255,255,255,0.98), rgba(255,255,255,0.99));
    border-radius: var(--radius-lg);
    padding: 40px;
    border:1px solid var(--glass-border);
    box-shadow: 0 10px 40px rgba(14,20,16,0.04);
  }

  .section-title{
    display:flex;
    align-items:flex-end;
    justify-content:space-between;
    gap:20px;
    margin-bottom:18px;
  }

  .section-title h2{
    margin:0;
    font-size:1.6rem;
    color:var(--forest);
  }

  .section-title .line{
    height:4px;
    background: linear-gradient(90deg,var(--sage),var(--forest));
    width:120px;
    border-radius: 6px;
    opacity:0.95;
  }

  /* About grid */
  .about-grid{
    display:grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 20px;
    margin-top:12px;
  }

  .about-item{
    background: var(--soft);
    padding:22px;
    border-radius: 14px;
    border:1px solid rgba(0,0,0,0.03);
    box-shadow: 0 6px 18px rgba(12,18,12,0.03);
    position:relative;
  }

  .about-item h3{ margin:0 0 8px 0; color:var(--forest); font-size:1.02rem;}
  .about-item p{ color:var(--muted); margin:0; font-size:0.96rem; }

  /* small control buttons within cards */
  .card-controls {
    position:absolute;
    top:12px;
    right:12px;
    display:flex;
    gap:8px;
  }
  .card-controls button{
    background:transparent;border:1px solid rgba(0,0,0,0.06);padding:6px 8px;border-radius:8px;cursor:pointer;font-weight:600;color:var(--forest)
  }

  /* Skills grid */
  .skills-grid{
    display:grid;
    grid-template-columns: repeat(3, 1fr);
    gap:20px;
    margin-top:12px;
  }

  .skill-category{
    background: var(--soft);
    padding:20px;
    border-radius:12px;
    border-left:6px solid var(--sage);
    box-shadow: 0 6px 14px rgba(8,12,8,0.03);
    position:relative;
  }

  .skill-category h3{ margin:0 0 10px 0; color:var(--forest); font-size:1.02rem;}
  .skill-category ul{ list-style:none; padding:0; margin:0; color:var(--muted);}
  .skill-category li{ padding:8px 0; border-bottom:1px dashed rgba(0,0,0,0.03); display:flex; justify-content:space-between; align-items:center; }

  .skill-controls { display:flex; gap:6px; }
  .small-btn { background:transparent;border:1px solid rgba(0,0,0,0.06); padding:6px 8px;border-radius:8px; cursor:pointer; color:var(--forest); font-weight:600; }

  /* Projects layout (cards) */
  .projects-grid{
    display:grid;
    grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
    gap:20px;
    margin-top:14px;
  }

  .project-card{
    background: var(--soft);
    padding:22px;
    border-radius:16px;
    border:1px solid rgba(0,0,0,0.03);
    box-shadow: 0 8px 26px rgba(8,12,8,0.04);
    transition: transform .18s ease, box-shadow .18s ease;
    position:relative;
  }

  .project-card:hover{
    transform: translateY(-6px);
    box-shadow: 0 14px 50px rgba(8,12,8,0.06);
  }

  .project-card h3{ margin:0 0 8px 0; color:var(--forest); font-size:1.05rem;}
  .project-card p{ margin:0 0 10px 0; color:var(--muted); font-size:0.95rem; }
  .tech-tags{ display:flex; flex-wrap:wrap; gap:8px; margin-top:10px }
  .tech-tag{
    background:var(--forest);
    color:white;
    padding:6px 12px;
    border-radius:999px;
    font-size:0.85rem;
    font-weight:600;
  }

  /* Education */
  .education-item{
    background: var(--soft);
    padding:18px;
    border-radius:12px;
    border-left:6px solid var(--sage);
    margin-bottom:14px;
    position:relative;
  }
  .education-item h3{ margin:0 0 6px 0; color:var(--forest); font-size:1.02rem;}
  .degree{ color:var(--forest); font-weight:600; }
  .year{ color:var(--muted); font-style:italic; font-size:0.95rem; }

  /* Footer */
  footer.site-footer{
    margin-top:36px;
    padding:26px 20px;
    text-align:center;
    color:var(--muted);
    font-size:0.95rem;
  }
  .social-links{ display:flex; gap:16px; justify-content:center; margin-top:10px;}
  .social-links a{ color:var(--forest); text-decoration:none; font-weight:600; padding:8px 10px; border-radius:8px;}
  .social-links a:hover{ color:white; background:var(--sage); }

  /* Responsive adjustments */
  @media (max-width: 1050px){
    .about-grid{ grid-template-columns: repeat(2,1fr); }
    .skills-grid{ grid-template-columns: repeat(2,1fr); }
    .hero-inner{ max-width:60%; }
  }

  @media (max-width: 720px){
    .site{ padding: 12px; margin: 18px auto 60px; }
    .hero{ flex-direction:column; padding:40px 22px; }
    .hero-inner{ max-width:100% }
    .hero-visual{ width:100%; min-height:160px; margin-top:18px; }
    .about-grid, .skills-grid{ grid-template-columns: 1fr; }
    .nav-links{ display:none; } /* simplified mobile nav */
    .hero h1{ font-size:1.8rem; }
  }

  /* Tiny flourish: subtle fade-in */
  .fade-up{ transform: translateY(6px); opacity:0; animation:fadeUp .6s ease forwards; }
  .fade-up.delay-1{ animation-delay:.08s }
  .fade-up.delay-2{ animation-delay:.16s }
  .fade-up.delay-3{ animation-delay:.24s }

  @keyframes fadeUp{
    to{ transform:none; opacity:1 }
  }

  /* ---------- MODAL STYLES (keeps the design language) ---------- */
  .modal-backdrop{ position:fixed; inset:0; display:none; align-items:center; justify-content:center; background: rgba(0,0,0,0.35); z-index:9999; }
  .modal { width:720px; max-width:94%; background: linear-gradient(180deg, rgba(255,255,255,0.98), rgba(255,255,255,0.99)); padding:20px 22px; border-radius:14px; border:1px solid var(--glass-border); box-shadow: 0 16px 50px rgba(8,12,8,0.08); }
  .modal h3{ margin:0 0 10px 0; color:var(--forest) }
  .modal label{ display:block; margin-top:10px; font-weight:700; color:var(--muted) }
  .modal input[type="text"], .modal textarea { width:100%; padding:10px; border-radius:10px; border:1px solid rgba(0,0,0,0.06); margin-top:6px; font-size:0.95rem; }
  .modal .row { display:flex; gap:8px; margin-top:12px; }
  .btn { background:var(--forest); color:white; border:none; padding:10px 14px; border-radius:10px; cursor:pointer; font-weight:700; }
  .btn.ghost { background:transparent; color:var(--forest); border:1px solid rgba(0,0,0,0.06); }
  .muted { color:var(--muted); font-size:0.95rem; margin-top:8px; }

  /* tiny confirm delete style */
  .danger { background:#b23b3b; }
</style>
</head>
<body>
  <div class="site">

    <!-- NAV -->
    <nav class="nav fade-up">
      <div class="brand">
        <span class="logo-dot" aria-hidden="true"></span>
        <span>SARMIENTO</span>
      </div>

      <div class="nav-links" aria-hidden="true">
        <a href="#about">About</a>
        <a href="#skills">Skills</a>
        <a href="#projects">Projects</a>
        <a href="#education">Education</a>
      </div>
    </nav>

    <!-- HERO -->
    <header class="hero fade-up delay-1" role="banner" aria-label="Intro">
      <div class="hero-inner">
        <h1>Carl Andrei — Aspiring Software Engineer</h1>
        <p class="lead">Full-Stack developer focused on building clean, modern, and intuitive digital experiences.
          I value elegant design, pragmatic engineering, and readable maintainable code.</p>
        <p style="margin-top:18px;color:var(--muted)"><strong>Location:</strong> Dasmariñas, Cavite, Philippines</p>
      </div>

      <!-- Organic blobs (SVG) -->
      <div class="hero-visual" aria-hidden="true">
        <!-- Blob 1 -->
        <svg class="blob blob-1" viewBox="0 0 600 600" xmlns="http://www.w3.org/2000/svg">
          <defs>
            <linearGradient id="g1" x1="0%" x2="100%">
              <stop offset="0%" stop-color="#A9C7A1"/>
              <stop offset="100%" stop-color="#2D6A4F"/>
            </linearGradient>
            <filter id="f1" x="-20%" y="-20%" width="140%" height="140%">
              <feGaussianBlur stdDeviation="18" />
            </filter>
          </defs>
          <g filter="url(#f1)">
            <path d="M476,330Q458,410,380,447Q302,484,238,449Q174,414,111,368Q48,322,82,242Q116,162,200,122Q284,82,354,122Q424,162,468,234Q512,306,476,330Z"
              fill="url(#g1)"></path>
          </g>
        </svg>

        <!-- Blob 2 -->
        <svg class="blob blob-2" viewBox="0 0 600 600" xmlns="http://www.w3.org/2000/svg">
          <defs>
            <linearGradient id="g2" x1="0%" x2="100%">
              <stop offset="0%" stop-color="#E9E5D8"/>
              <stop offset="100%" stop-color="#CFE2CC"/>
            </linearGradient>
            <filter id="f2" x="-20%" y="-20%" width="140%" height="140%">
              <feGaussianBlur stdDeviation="10" />
            </filter>
          </defs>
          <g filter="url(#f2)">
            <path d="M425,300Q392,380,318,405Q244,430,200,381Q156,332,120,281Q84,230,143,170Q202,110,274,120Q346,130,392,172Q438,214,448,262Q458,310,425,300Z"
              fill="url(#g2)"></path>
          </g>
        </svg>

        <!-- Blob 3 -->
        <svg class="blob blob-3" viewBox="0 0 400 400" xmlns="http://www.w3.org/2000/svg">
          <defs>
            <linearGradient id="g3" x1="0%" x2="100%">
              <stop offset="0%" stop-color="#CDE3CF"/>
              <stop offset="100%" stop-color="#92B48D"/>
            </linearGradient>
            <filter id="f3" x="-20%" y="-20%" width="140%" height="140%">
              <feGaussianBlur stdDeviation="6" />
            </filter>
          </defs>
          <g filter="url(#f3)">
            <path d="M300,200Q274,270,210,292Q146,314,112,269Q78,224,62,170Q46,116,92,84Q138,52,196,60Q254,68,292,106Q330,144,300,200Z"
              fill="url(#g3)"></path>
          </g>
        </svg>
      </div>
    </header>

    <!-- ABOUT -->
    <section id="about" class="site-section">
      <div class="section-wrap fade-up delay-2">
        <div class="section-title">
          <h2>About Myself</h2>
          <div style="display:flex;gap:12px;align-items:center">
            <div class="line" aria-hidden="true"></div>
            <button class="btn" onclick="openModal('about','create')">Add About</button>
          </div>
        </div>

        <div id="about-grid" class="about-grid" role="list">
          <!-- JS will render about cards here -->
        </div>
      </div>
    </section>

    <!-- SKILLS -->
    <section id="skills" class="site-section">
      <div class="section-wrap fade-up delay-2">
        <div class="section-title">
          <h2>Technical Skills</h2>
          <div style="display:flex;gap:12px;align-items:center">
            <div class="line" aria-hidden="true"></div>
            <button class="btn" onclick="openModal('skills','create')">Add Skill</button>
          </div>
        </div>

        <div id="skills-grid" class="skills-grid" role="list">
          <!-- JS will render skills categories here -->
        </div>
      </div>
    </section>

    <!-- PROJECTS -->
    <section id="projects" class="site-section">
      <div class="section-wrap fade-up delay-3">
        <div class="section-title">
          <h2>Projects</h2>
          <div style="display:flex;gap:12px;align-items:center">
            <div class="line" aria-hidden="true"></div>
            <button class="btn" onclick="openModal('projects','create')">Add Project</button>
          </div>
        </div>

        <div id="projects-grid" class="projects-grid">
          <!-- JS will render project cards -->
        </div>
      </div>
    </section>

    <!-- EDUCATION -->
    <section id="education" class="site-section">
      <div class="section-wrap fade-up delay-3">
        <div class="section-title">
          <h2>Education & Certifications</h2>
          <div style="display:flex;gap:12px;align-items:center">
            <div class="line" aria-hidden="true"></div>
            <button class="btn" onclick="openModal('education','create')">Add Education</button>
          </div>
        </div>

        <div id="education-list">
          <!-- JS renders education items -->
        </div>
      </div>
    </section>

    <!-- FOOTER -->
    <footer class="site-footer fade-up delay-3">
      <div>&copy; 2024 Carl Andrei. All rights reserved.</div>
      <div class="social-links" aria-hidden="true">
        <a href="mailto:carlandrei@email.com">Email</a>
        <a href="https://github.com/jangcarl" target="_blank" rel="noopener">GitHub</a>
        <a href="https://linkedin.com/in/carlandrei" target="_blank" rel="noopener">LinkedIn</a>
      </div>
    </footer>

  </div>

  <!-- ---------- MODAL MARKUP (single reusable modal) ---------- -->
  <div id="modal-backdrop" class="modal-backdrop" aria-hidden="true">
    <div class="modal" role="dialog" aria-modal="true" aria-labelledby="modalTitle">
      <h3 id="modalTitle">Modal</h3>
      <div id="modal-body">
        <!-- dynamic form content -->
      </div>

      <div style="display:flex;justify-content:flex-end;gap:10px;margin-top:14px">
        <button class="btn ghost" onclick="closeModal()">Cancel</button>
        <button id="modal-save-btn" class="btn">Save</button>
      </div>
      <div id="modal-msg" class="muted" style="display:none"></div>
    </div>
  </div>

<script>
/* ---------- Utilities ---------- */
const API_BASE = 'api.php';
function jsonFetch(url, opts={}) {
  return fetch(url, opts).then(async r=>{
    if (!r.ok) {
      let t = await r.text(); throw new Error(t || 'Request failed');
    }
    return r.json();
  });
}
function el(tag, attrs={}, children='') {
  const e = document.createElement(tag);
  for (const k in attrs) e.setAttribute(k, attrs[k]);
  if (typeof children === 'string') e.innerHTML = children;
  else if (Array.isArray(children)) children.forEach(c => e.appendChild(c));
  return e;
}
function closeModal(){ document.getElementById('modal-backdrop').style.display='none'; document.getElementById('modal-body').innerHTML=''; document.getElementById('modal-msg').style.display='none'; }

/* ---------- Modal CRUD flow ---------- */
let currentModal = { section: null, mode: null, record: null };

function openModal(section, mode, record=null) {
  currentModal = { section, mode, record };
  const titleMap = {
    about: {create: 'Add About', edit: 'Edit About'},
    skills: {create: 'Add Skill', edit: 'Edit Skill'},
    projects: {create: 'Add Project', edit: 'Edit Project'},
    education: {create: 'Add Education', edit: 'Edit Education'}
  };
  document.getElementById('modalTitle').textContent = titleMap[section][mode];
  const body = document.getElementById('modal-body');
  body.innerHTML = '';

  if (section === 'about') {
    body.appendChild(el('label', {}, 'Title'));
    const t = el('input', { type: 'text', id: 'fld-title', value: record ? record.title : '' });
    body.appendChild(t);
    body.appendChild(el('label', {}, 'Content'));
    const ta = el('textarea', { id: 'fld-content', rows: 5 }, record ? record.content : '');
    body.appendChild(ta);
  } else if (section === 'skills') {
    body.appendChild(el('label', {}, 'Category'));
    body.appendChild(el('input', { type: 'text', id: 'fld-category', value: record ? record.category : '' }));
    body.appendChild(el('label', {}, 'Skill'));
    body.appendChild(el('input', { type: 'text', id: 'fld-skill', value: record ? record.skill : '' }));
  } else if (section === 'projects') {
    body.appendChild(el('label', {}, 'Title'));
    body.appendChild(el('input', { type: 'text', id: 'fld-title', value: record ? record.title : '' }));
    body.appendChild(el('label', {}, 'Description'));
    body.appendChild(el('textarea', { id: 'fld-description', rows:4 }, record ? record.description : ''));
    body.appendChild(el('label', {}, 'Tech Tags (comma separated)'));
    body.appendChild(el('input', { type: 'text', id: 'fld-tech', value: record ? record.tech_tags : '' }));
  } else if (section === 'education') {
    body.appendChild(el('label', {}, 'Institution'));
    body.appendChild(el('input', { type: 'text', id: 'fld-institution', value: record ? record.institution : '' }));
    body.appendChild(el('label', {}, 'Degree'));
    body.appendChild(el('input', { type: 'text', id: 'fld-degree', value: record ? record.degree : '' }));
    body.appendChild(el('label', {}, 'Year'));
    body.appendChild(el('input', { type: 'text', id: 'fld-year', value: record ? record.year : '' }));
    body.appendChild(el('label', {}, 'Notes'));
    body.appendChild(el('textarea', { id: 'fld-notes', rows:3 }, record ? record.notes : ''));
  }

  document.getElementById('modal-backdrop').style.display = 'flex';
  document.getElementById('modal-save-btn').onclick = onModalSave;
}

/* ---------- Save handler ---------- */
async function onModalSave() {
  const sec = currentModal.section;
  const mode = currentModal.mode;
  let payload = {};

  try {
    if (sec === 'about') {
      payload.title = document.getElementById('fld-title').value.trim();
      payload.content = document.getElementById('fld-content').value.trim();
      if (!payload.title || !payload.content) throw 'Title & content required';
    } else if (sec === 'skills') {
      payload.category = document.getElementById('fld-category').value.trim();
      payload.skill = document.getElementById('fld-skill').value.trim();
      if (!payload.category || !payload.skill) throw 'Category & skill required';
    } else if (sec === 'projects') {
      payload.title = document.getElementById('fld-title').value.trim();
      payload.description = document.getElementById('fld-description').value.trim();
      payload.tech_tags = document.getElementById('fld-tech').value.trim();
      if (!payload.title || !payload.description) throw 'Title & description required';
    } else if (sec === 'education') {
      payload.institution = document.getElementById('fld-institution').value.trim();
      payload.degree = document.getElementById('fld-degree').value.trim();
      payload.year = document.getElementById('fld-year').value.trim();
      payload.notes = document.getElementById('fld-notes').value.trim();
      if (!payload.institution || !payload.degree) throw 'Institution & degree required';
    }

    // mode: create / edit
    if (mode === 'edit' && currentModal.record && currentModal.record.id) payload.id = currentModal.record.id;

    const method = (mode === 'create') ? 'POST' : 'PUT';
    const url = `${API_BASE}?resource=${sec}`;
    const res = await jsonFetch(url, {
      method,
      headers: {'Content-Type':'application/json'},
      body: JSON.stringify(payload)
    });

    // success
    closeModal();
    await loadAll(); // refresh UI
  } catch (err) {
    const msg = document.getElementById('modal-msg');
    msg.style.display = 'block';
    msg.textContent = typeof err === 'string' ? err : (err.message || 'Error');
  }
}

/* ---------- Delete flow (confirm modal) ---------- */
function openDeleteConfirm(section, record) {
  currentModal = { section, mode: 'delete', record };
  document.getElementById('modalTitle').textContent = 'Confirm Delete';
  const body = document.getElementById('modal-body');
  body.innerHTML = `<p class="muted">Are you sure you want to delete this ${section.slice(0,-1)}? This action cannot be undone.</p>
    <div style="margin-top:8px"><strong>${escapeHtml(record.title||record.institution||record.category||record.skill||record.name||'')}</strong></div>`;

  document.getElementById('modal-backdrop').style.display='flex';
  const saveBtn = document.getElementById('modal-save-btn');
  saveBtn.textContent = 'Delete';
  saveBtn.classList.add('danger');
  saveBtn.onclick = async function() {
    try {
      const res = await jsonFetch(`${API_BASE}?resource=${section}`, {
        method: 'DELETE',
        headers: {'Content-Type':'application/json'},
        body: JSON.stringify({ id: record.id })
      });
      closeModal();
      saveBtn.textContent = 'Save';
      saveBtn.classList.remove('danger');
      await loadAll();
    } catch (e) {
      const msg = document.getElementById('modal-msg'); msg.style.display='block'; msg.textContent = e.message || e;
    }
  };
}

/* ---------- Load & Render UI ---------- */
async function loadAll() {
  await Promise.all([loadAbout(), loadSkills(), loadProjects(), loadEducation()]);
}

function escapeHtml(s){ if(!s) return ''; return s.replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;'); }

async function loadAbout() {
  const grid = document.getElementById('about-grid');
  grid.innerHTML = 'Loading...';
  const rows = await jsonFetch(`${API_BASE}?resource=about`);
  grid.innerHTML = '';
  if (!rows.length) {
    grid.innerHTML = '<div style="grid-column:1/-1;color:var(--muted)">No about items yet.</div>';
    return;
  }
  rows.forEach(r => {
    const card = document.createElement('div'); card.className='about-item';
    const controls = document.createElement('div'); controls.className='card-controls';
    const editBtn = el('button', {}, 'Edit'); editBtn.onclick = ()=>openModal('about','edit', r);
    const delBtn = el('button', {}, 'Delete'); delBtn.onclick = ()=>openDeleteConfirm('about', r);
    controls.appendChild(editBtn); controls.appendChild(delBtn);

    card.appendChild(controls);
    card.appendChild(el('h3', {}, escapeHtml(r.title)));
    card.appendChild(el('p', {}, escapeHtml(r.content)));
    grid.appendChild(card);
  });
}

async function loadSkills() {
  const grid = document.getElementById('skills-grid');
  grid.innerHTML = 'Loading...';
  const rows = await jsonFetch(`${API_BASE}?resource=skills`);
  grid.innerHTML = '';
  if (!rows.length) { grid.innerHTML = '<div style="grid-column:1/-1;color:var(--muted)">No skills yet.</div>'; return; }

  // group by category for display (simple approach)
  const grouped = {};
  rows.forEach(r => { if (!grouped[r.category]) grouped[r.category]=[]; grouped[r.category].push(r); });
  Object.keys(grouped).forEach(cat=>{
    const box = el('div',{class:'skill-category'});
    const controls = el('div', {class:'card-controls'});
    // optionally provide a category-level add? we'll keep add button at top
    box.appendChild(el('h3', {}, escapeHtml(cat)));
    const ul = el('ul');
    grouped[cat].forEach(item=>{
      const li = el('li');
      li.innerHTML = `<span>${escapeHtml(item.skill)}</span>`;
      const sc = el('div', {class:'skill-controls'});
      const eb = el('button', {class:'small-btn'}, 'Edit'); eb.onclick = ()=>openModal('skills','edit', item);
      const db = el('button', {class:'small-btn'}, 'Delete'); db.onclick = ()=>openDeleteConfirm('skills', item);
      sc.appendChild(eb); sc.appendChild(db);
      li.appendChild(sc);
      ul.appendChild(li);
    });
    box.appendChild(ul);
    grid.appendChild(box);
  });
}

async function loadProjects() {
  const grid = document.getElementById('projects-grid');
  grid.innerHTML = 'Loading...';
  const rows = await jsonFetch(`${API_BASE}?resource=projects`);
  grid.innerHTML = '';
  if (!rows.length) { grid.innerHTML = '<div style="grid-column:1/-1;color:var(--muted)">No projects yet.</div>'; return; }

  rows.forEach(p=>{
    const card = el('article', {class: 'project-card'});
    const ctrl = el('div', {class:'card-controls'});
    const eb = el('button', {}, 'Edit'); eb.onclick = ()=>openModal('projects','edit', p);
    const db = el('button', {}, 'Delete'); db.onclick = ()=>openDeleteConfirm('projects', p);
    ctrl.appendChild(eb); ctrl.appendChild(db);
    card.appendChild(ctrl);
    card.appendChild(el('h3', {}, escapeHtml(p.title)));
    card.appendChild(el('p', {}, escapeHtml(p.description)));
    const tagWrap = el('div', {class:'tech-tags'});
    (p.tech_tags||'').split(',').map(t=>t.trim()).filter(Boolean).forEach(tag=>{
      tagWrap.appendChild(el('span', {class:'tech-tag'}, escapeHtml(tag)));
    });
    card.appendChild(tagWrap);
    grid.appendChild(card);
  });
}

async function loadEducation(){
  const list = document.getElementById('education-list');
  list.innerHTML = 'Loading...';
  const rows = await jsonFetch(`${API_BASE}?resource=education`);
  list.innerHTML = '';
  if (!rows.length) { list.innerHTML = '<div style="color:var(--muted)">No education items yet.</div>'; return; }
  rows.forEach(e=>{
    const item = el('div', {class:'education-item'});
    const ctrl = el('div', {class:'card-controls'});
    const eb = el('button', {}, 'Edit'); eb.onclick = ()=>openModal('education','edit', e);
    const db = el('button', {}, 'Delete'); db.onclick = ()=>openDeleteConfirm('education', e);
    ctrl.appendChild(eb); ctrl.appendChild(db);
    item.appendChild(ctrl);
    item.appendChild(el('h3', {}, escapeHtml(e.institution)));
    item.appendChild(el('div', {}, `<span class="degree">${escapeHtml(e.degree)}</span> <span class="year">${escapeHtml(e.year||'')}</span>`));
    item.appendChild(el('p', {style:'color:var(--muted); margin-top:8px'}, escapeHtml(e.notes||'')));
    list.appendChild(item);
  });
}

/* load on ready */
document.addEventListener('DOMContentLoaded', ()=>{
  loadAll();
  // close modal on backdrop click
  document.getElementById('modal-backdrop').addEventListener('click', (ev)=>{
    if (ev.target === document.getElementById('modal-backdrop')) {
      closeModal();
      document.getElementById('modal-save-btn').textContent = 'Save';
      document.getElementById('modal-save-btn').classList.remove('danger');
    }
  });
});
</script>
</body>
</html>
