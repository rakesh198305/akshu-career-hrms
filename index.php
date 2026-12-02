<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Akshu Career — Enterprise HRMS & Recruitment Suite (MySQL Edition)</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');
    body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #f8fafc; color: #0f172a; }
    .sidebar-link.active { background: linear-gradient(90deg, rgba(245,158,11,0.16) 0%, rgba(245,158,11,0.03) 100%); color: #f59e0b; border-right: 3px solid #f59e0b; }
    .kanban-col { min-height: 460px; }
    ::-webkit-scrollbar { width: 6px; height: 6px; }
    ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 9999px; }
    @media print {
      body * { visibility: hidden; }
      #resume-print-area, #resume-print-area * { visibility: visible; }
      #resume-print-area { position: fixed; left: 0; top: 0; width: 100%; box-shadow: none !important; border: none !important; }
    }
  </style>
</head>
<body class="antialiased">

  <!-- TOAST NOTIFICATION -->
  <div id="toast" class="fixed bottom-5 right-5 z-50 hidden items-center gap-3 px-4 py-3 rounded-xl shadow-xl text-sm font-medium text-white bg-slate-900 border border-slate-700 transition-all">
    <i id="toast-icon" class="fa-solid fa-circle-check text-amber-400"></i>
    <span id="toast-msg">Saved to MySQL</span>
  </div>

  <!-- CHANGE PASSWORD MODAL -->
  <div id="pwd-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-950/60 p-4">
    <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl border border-slate-200">
      <div class="flex items-center justify-between mb-4">
        <h3 class="font-extrabold text-slate-900 text-base">Change Account Password</h3>
        <button onclick="closePwdModal()" class="text-slate-400 hover:text-slate-700"><i class="fa-solid fa-xmark"></i></button>
      </div>
      <form onsubmit="submitChangePassword(event)" class="space-y-3 text-xs">
        <div>
          <label class="font-bold text-slate-700 block mb-1">Current Password</label>
          <input type="password" id="cp-old" required class="w-full px-3 py-2 rounded-lg border border-slate-300" />
        </div>
        <div>
          <label class="font-bold text-slate-700 block mb-1">New Password (Min 6 chars)</label>
          <input type="password" id="cp-new" required minlength="6" class="w-full px-3 py-2 rounded-lg border border-slate-300" />
        </div>
        <div class="flex justify-end gap-2 pt-2">
          <button type="button" onclick="closePwdModal()" class="px-4 py-2 rounded-lg border border-slate-300 font-bold">Cancel</button>
          <button type="submit" class="px-4 py-2 rounded-lg bg-amber-500 text-slate-950 font-extrabold">Update Password</button>
        </div>
      </form>
    </div>
  </div>

  <!-- ====================================================================== -->
  <!-- VIEW 1: ROLE-BASED LOGIN SCREEN (Server-Side PHP + MySQL Session)      -->
  <!-- ====================================================================== -->
  <div id="login-screen" class="min-h-screen flex items-center justify-center bg-gradient-to-br from-slate-950 via-slate-900 to-slate-950 p-4">
    <div class="w-full max-w-5xl grid grid-cols-1 lg:grid-cols-12 bg-white rounded-3xl shadow-2xl overflow-hidden border border-slate-200">
      <div class="lg:col-span-5 bg-slate-900 text-white p-8 lg:p-10 flex flex-col justify-between relative overflow-hidden">
        <div>
          <div class="flex items-center gap-3 mb-8">
            <div class="w-11 h-11 rounded-xl bg-gradient-to-br from-amber-400 to-orange-600 flex items-center justify-center text-slate-950 font-extrabold text-xl shadow-lg">
              AC
            </div>
            <div>
              <h1 class="text-xl font-extrabold tracking-tight text-white">Akshu Career</h1>
              <p class="text-xs text-amber-400 font-semibold uppercase tracking-wider">HRMS & Recruitment Cloud</p>
            </div>
          </div>

          <h2 class="text-2xl font-bold leading-snug mb-3">Centralised Staffing & ATS Platform</h2>
          <p class="text-sm text-slate-300 leading-relaxed mb-6">
            100% MySQL database-driven recruitment suite with AI CV Parsing, Weighted Candidate Matching, ATS Resume Formatting, and Role-Based Access Control.
          </p>

          <div class="space-y-3 text-xs text-slate-300">
            <div class="flex items-center gap-2.5"><i class="fa-solid fa-database text-amber-400"></i><span>Zero LocalStorage — Live PHP + MySQL Persistence</span></div>
            <div class="flex items-center gap-2.5"><i class="fa-solid fa-user-shield text-amber-400"></i><span>Role-Based Permissions (Admin, Manager, Recruiter)</span></div>
            <div class="flex items-center gap-2.5"><i class="fa-solid fa-wand-magic-sparkles text-amber-400"></i><span>AI CV Extraction, JD Matching & ATS Resume Builder</span></div>
          </div>
        </div>

        <div class="mt-8 pt-6 border-t border-slate-800">
          <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400 mb-2.5">Quick Fill Role Credentials (Pass: <span class="text-amber-400"></span>)</p>
          <div class="grid grid-cols-3 gap-2">
            <button type="button" onclick="fillDemoLogin('admin@akshucareer.com')" class="px-2.5 py-2 rounded-lg bg-slate-800 hover:bg-amber-500 hover:text-slate-950 text-xs font-semibold transition text-center border border-slate-700">
              <i class="fa-solid fa-crown block mb-1"></i>Admin
            </button>
            <button type="button" onclick="fillDemoLogin('manager@akshucareer.com')" class="px-2.5 py-2 rounded-lg bg-slate-800 hover:bg-amber-500 hover:text-slate-950 text-xs font-semibold transition text-center border border-slate-700">
              <i class="fa-solid fa-briefcase block mb-1"></i>Manager
            </button>
            <button type="button" onclick="fillDemoLogin('recruiter@akshucareer.com')" class="px-2.5 py-2 rounded-lg bg-slate-800 hover:bg-amber-500 hover:text-slate-950 text-xs font-semibold transition text-center border border-slate-700">
              <i class="fa-solid fa-user-tie block mb-1"></i>Recruiter
            </button>
          </div>
        </div>
      </div>

      <div class="lg:col-span-7 p-8 lg:p-12 flex flex-col justify-center">
        <div class="max-w-md w-full mx-auto">
          <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-amber-50 text-amber-700 border border-amber-200 mb-4">
            <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span> MySQL Server Connected
          </span>
          <h3 class="text-2xl font-extrabold text-slate-900 mb-1">Sign in to Workspace</h3>
          <p class="text-sm text-slate-500 mb-6">Access modules authorized for your role at Akshu Career.</p>

          <div id="login-error" class="hidden mb-4 p-3 rounded-xl bg-red-50 border border-red-200 text-red-700 text-xs font-semibold"></div>

          <form id="login-form" onsubmit="handleLogin(event)" class="space-y-4">
            <div>
              <label class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1.5">Work Email Address</label>
              <div class="relative">
                <i class="fa-solid fa-envelope absolute left-3.5 top-3.5 text-slate-400 text-sm"></i>
                <input type="email" id="login-email" required placeholder="admin@akshucareer.com"
                  class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-amber-500 focus:border-amber-500 outline-none" />
              </div>
            </div>

            <div>
              <label class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1.5">Password</label>
              <div class="relative">
                <i class="fa-solid fa-lock absolute left-3.5 top-3.5 text-slate-400 text-sm"></i>
                <input type="password" id="login-password" required placeholder="••••••••••"
                  class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-amber-500 focus:border-amber-500 outline-none" />
              </div>
            </div>

            <button type="submit" id="login-btn"
              class="w-full py-3 rounded-xl bg-gradient-to-r from-amber-500 to-orange-600 hover:from-amber-600 hover:to-orange-700 text-white font-bold text-sm shadow-lg shadow-amber-500/25 transition flex items-center justify-center gap-2">
              <span>Authenticate & Load MySQL Data</span>
              <i class="fa-solid fa-arrow-right"></i>
            </button>
          </form>

          <div class="mt-7 p-4 rounded-2xl bg-slate-50 border border-slate-200">
            <p class="text-xs font-bold text-slate-700 mb-2">Role-Based Access Control (RBAC) Matrix:</p>
            <ul class="text-[11px] text-slate-600 space-y-1">
              <li><strong class="text-slate-900">Admin:</strong> Full access + Staff User/Role Management + Delete records</li>
              <li><strong class="text-slate-900">Manager:</strong> Add Clients, Create Job JDs, View Reports + Full ATS</li>
              <li><strong class="text-slate-900">Recruiter:</strong> AI CV Parsing, Candidate DB, AI Matching, Pipeline & CV Studio</li>
            </ul>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- ====================================================================== -->
  <!-- VIEW 2: MAIN HRMS & RECRUITMENT DASHBOARD APPLICATION                  -->
  <!-- ====================================================================== -->
  <div id="app-shell" class="hidden min-h-screen flex flex-col lg:flex-row">
    <aside class="w-full lg:w-64 bg-slate-950 text-slate-300 flex flex-col justify-between shrink-0">
      <div>
        <div class="p-5 border-b border-slate-800 flex items-center justify-between">
          <div class="flex items-center gap-3">
            <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-amber-400 to-orange-600 flex items-center justify-center text-slate-950 font-extrabold text-base">
              AC
            </div>
            <div>
              <span class="font-extrabold text-white tracking-tight block leading-none">Akshu Career</span>
              <span class="text-[10px] text-emerald-400 font-semibold uppercase tracking-wider">MySQL Live Sync</span>
            </div>
          </div>
        </div>

        <div class="p-4 mx-3 mt-4 rounded-xl bg-slate-900 border border-slate-800">
          <div class="flex items-center justify-between mb-1">
            <span id="nav-user-role" class="px-2 py-0.5 rounded text-[10px] font-extrabold uppercase tracking-wider bg-amber-500/20 text-amber-400 border border-amber-500/30">
              ROLE
            </span>
            <span class="text-[10px] text-slate-400"><i class="fa-solid fa-circle text-emerald-400 text-[8px] mr-1"></i>DB Online</span>
          </div>
          <p id="nav-user-name" class="text-sm font-bold text-white truncate">User Name</p>
          <p id="nav-user-email" class="text-[11px] text-slate-400 truncate">email@akshucareer.com</p>
        </div>

        <nav class="mt-4 px-2 space-y-1 text-sm font-medium">
          <button onclick="switchTab('dashboard')" data-tab="dashboard" class="sidebar-link active w-full flex items-center gap-3 px-3.5 py-2.5 rounded-lg hover:bg-slate-900 transition text-left">
            <i class="fa-solid fa-chart-pie w-4 text-center"></i>
            <span>Recruitment Dashboard</span>
          </button>

          <button onclick="switchTab('parser')" data-tab="parser" class="sidebar-link w-full flex items-center gap-3 px-3.5 py-2.5 rounded-lg hover:bg-slate-900 transition text-left">
            <i class="fa-solid fa-file-import w-4 text-center"></i>
            <span>AI CV Parser & DB</span>
          </button>

          <button onclick="switchTab('pipeline')" data-tab="pipeline" class="sidebar-link w-full flex items-center gap-3 px-3.5 py-2.5 rounded-lg hover:bg-slate-900 transition text-left">
            <i class="fa-solid fa-columns w-4 text-center"></i>
            <span>Candidate ATS Pipeline</span>
          </button>

          <button onclick="switchTab('matcher')" data-tab="matcher" class="sidebar-link w-full flex items-center gap-3 px-3.5 py-2.5 rounded-lg hover:bg-slate-900 transition text-left">
            <i class="fa-solid fa-wand-magic-sparkles w-4 text-center"></i>
            <span>AI Candidate Matching</span>
          </button>

          <button onclick="switchTab('cvstudio')" data-tab="cvstudio" class="sidebar-link w-full flex items-center gap-3 px-3.5 py-2.5 rounded-lg hover:bg-slate-900 transition text-left">
            <i class="fa-solid fa-file-lines w-4 text-center"></i>
            <span>ATS CV Formatting Studio</span>
          </button>

          <button onclick="switchTab('clients')" data-tab="clients" class="sidebar-link w-full flex items-center gap-3 px-3.5 py-2.5 rounded-lg hover:bg-slate-900 transition text-left">
            <i class="fa-solid fa-building w-4 text-center"></i>
            <span>Clients & Job Openings</span>
          </button>

          <button id="menu-users" onclick="switchTab('users')" data-tab="users" class="sidebar-link hidden w-full flex items-center gap-3 px-3.5 py-2.5 rounded-lg hover:bg-slate-900 transition text-left">
            <i class="fa-solid fa-users-gear w-4 text-center text-amber-400"></i>
            <span>Staff & Role Control</span>
          </button>

           
        </nav>
      </div>

      <div class="p-4 border-t border-slate-800 space-y-2">
        <button onclick="openPwdModal()" class="w-full py-2 px-4 rounded-xl bg-slate-900 hover:bg-slate-800 text-amber-400 text-xs font-bold border border-slate-800 transition flex items-center justify-center gap-2">
          <i class="fa-solid fa-key"></i>
          <span>Change Password</span>
        </button>
        <button onclick="handleLogout()" class="w-full py-2.5 px-4 rounded-xl bg-slate-900 hover:bg-red-600/20 hover:text-red-400 text-slate-300 text-xs font-bold border border-slate-800 transition flex items-center justify-center gap-2">
          <i class="fa-solid fa-right-from-bracket"></i>
          <span>Sign Out Safely</span>
        </button>
      </div>
    </aside>

    <main class="flex-1 overflow-y-auto p-5 lg:p-8">
      <header class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-6 mb-6 border-b border-slate-200">
        <div>
          <h2 id="page-title" class="text-2xl font-extrabold text-slate-900">Recruitment Command Center</h2>
          <p id="page-subtitle" class="text-xs text-slate-500 mt-0.5">Live metrics synchronized directly with MySQL database</p>
        </div>
        <div class="flex items-center gap-2.5">
          <button onclick="loadBootstrapData(true)" class="px-3.5 py-2 rounded-xl bg-white border border-slate-200 hover:bg-slate-50 text-xs font-bold text-slate-700 shadow-sm flex items-center gap-2">
            <i class="fa-solid fa-rotate text-amber-500"></i> Refresh MySQL
          </button>
          <button onclick="switchTab('parser')" class="px-4 py-2 rounded-xl bg-amber-500 hover:bg-amber-600 text-slate-950 text-xs font-extrabold shadow-sm flex items-center gap-2">
            <i class="fa-solid fa-plus"></i> Parse New CV
          </button>
        </div>
      </header>

      <!-- TAB 1: DASHBOARD -->
      <section id="tab-dashboard" class="tab-panel space-y-6">
        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-5 gap-4">
          <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
            <div class="flex items-center justify-between text-xs font-bold text-slate-500 uppercase">
              <span>Candidate DB</span>
              <i class="fa-solid fa-users text-amber-500 text-base"></i>
            </div>
            <p id="kpi-candidates" class="text-3xl font-extrabold text-slate-900 mt-2">0</p>
            <p class="text-[11px] text-slate-400 mt-1">Stored in MySQL `candidates`</p>
          </div>
          <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
            <div class="flex items-center justify-between text-xs font-bold text-slate-500 uppercase">
              <span>Active Openings</span>
              <i class="fa-solid fa-briefcase text-orange-500 text-base"></i>
            </div>
            <p id="kpi-jobs" class="text-3xl font-extrabold text-slate-900 mt-2">0</p>
            <p class="text-[11px] text-slate-400 mt-1">Across active corporate clients</p>
          </div>
          <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
            <div class="flex items-center justify-between text-xs font-bold text-slate-500 uppercase">
              <span>In Pipeline</span>
              <i class="fa-solid fa-filter text-blue-500 text-base"></i>
            </div>
            <p id="kpi-pipeline" class="text-3xl font-extrabold text-slate-900 mt-2">0</p>
            <p class="text-[11px] text-slate-400 mt-1">Screening, Interview & Offer</p>
          </div>
          <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
            <div class="flex items-center justify-between text-xs font-bold text-slate-500 uppercase">
              <span>Joined / Hired</span>
              <i class="fa-solid fa-circle-check text-emerald-500 text-base"></i>
            </div>
            <p id="kpi-joined" class="text-3xl font-extrabold text-emerald-600 mt-2">0</p>
            <p class="text-[11px] text-slate-400 mt-1">Successful placements</p>
          </div>
          <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
            <div class="flex items-center justify-between text-xs font-bold text-slate-500 uppercase">
              <span>Avg AI Match</span>
              <i class="fa-solid fa-bolt text-purple-500 text-base"></i>
            </div>
            <p id="kpi-match" class="text-3xl font-extrabold text-slate-900 mt-2">0%</p>
            <p class="text-[11px] text-slate-400 mt-1">JD-to-Resume alignment</p>
          </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
          <div class="lg:col-span-5 bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
            <h3 class="font-bold text-slate-900 text-base mb-4">ATS Stage Conversion Funnel</h3>
            <div id="funnel-bars" class="space-y-3.5"></div>
          </div>

          <div class="lg:col-span-7 bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
            <div class="flex items-center justify-between mb-4">
              <h3 class="font-bold text-slate-900 text-base">Recruiter Productivity Leaderboard</h3>
              <span class="text-[11px] font-semibold px-2.5 py-1 rounded-full bg-amber-50 text-amber-700 border border-amber-200">Live SQL Aggregation</span>
            </div>
            <div class="overflow-x-auto">
              <table class="w-full text-left text-xs">
                <thead>
                  <tr class="border-b border-slate-200 text-slate-500 uppercase">
                    <th class="py-2.5">Team Member</th>
                    <th class="py-2.5">Role</th>
                    <th class="py-2.5 text-center">CVs Sourced</th>
                    <th class="py-2.5 text-center">Interviews</th>
                    <th class="py-2.5 text-center">Offers</th>
                    <th class="py-2.5 text-center">Joined</th>
                  </tr>
                </thead>
                <tbody id="productivity-table" class="divide-y divide-slate-100"></tbody>
              </table>
            </div>
          </div>
        </div>

        <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
          <h3 class="font-bold text-slate-900 text-base mb-3">MySQL Real-Time Audit Trail</h3>
          <div id="activity-feed" class="divide-y divide-slate-100 text-xs"></div>
        </div>
      </section>

      <!-- TAB 2: AI CV PARSER -->
      <section id="tab-parser" class="tab-panel hidden space-y-6">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
          <div class="lg:col-span-5 bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-4">
            <div class="flex items-center justify-between">
              <h3 class="font-bold text-slate-900">1. Paste or Upload Resume</h3>
              <label class="cursor-pointer px-3 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-xs font-bold text-slate-700">
                <i class="fa-solid fa-upload mr-1"></i> .TXT File
                <input type="file" accept=".txt" onchange="handleResumeFileUpload(event)" class="hidden" />
              </label>
            </div>
            <div class="flex flex-wrap gap-1.5">
              <button type="button" onclick="loadSampleResume('fullstack')" class="px-2.5 py-1 rounded-md bg-amber-50 hover:bg-amber-100 text-amber-800 border border-amber-200 text-[11px] font-semibold">Sample: Full Stack Dev</button>
              <button type="button" onclick="loadSampleResume('sales')" class="px-2.5 py-1 rounded-md bg-amber-50 hover:bg-amber-100 text-amber-800 border border-amber-200 text-[11px] font-semibold">Sample: Sales Manager</button>
              <button type="button" onclick="loadSampleResume('hr')" class="px-2.5 py-1 rounded-md bg-amber-50 hover:bg-amber-100 text-amber-800 border border-amber-200 text-[11px] font-semibold">Sample: HR Specialist</button>
            </div>
            <textarea id="raw-cv-text" rows="11" placeholder="Paste candidate resume text here..."
              class="w-full p-3.5 rounded-xl border border-slate-300 text-xs font-mono focus:ring-2 focus:ring-amber-500 outline-none"></textarea>
            <button type="button" onclick="runAICVParser()"
              class="w-full py-3 rounded-xl bg-slate-900 hover:bg-slate-800 text-amber-400 font-bold text-xs shadow transition flex items-center justify-center gap-2">
              <i class="fa-solid fa-wand-magic-sparkles"></i> Extract Structured Profile with AI Parser
            </button>
          </div>

          <div class="lg:col-span-7 bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
            <h3 class="font-bold text-slate-900 mb-4">2. Review Extracted Fields & Save to MySQL</h3>
            <form id="candidate-form" onsubmit="saveCandidateToMySQL(event)" class="grid grid-cols-1 sm:grid-cols-2 gap-3.5 text-xs">
              <div><label class="font-bold text-slate-700 block mb-1">Full Name *</label><input type="text" id="cand-name" required class="w-full px-3 py-2 rounded-lg border border-slate-300" /></div>
              <div><label class="font-bold text-slate-700 block mb-1">Email Address *</label><input type="email" id="cand-email" required class="w-full px-3 py-2 rounded-lg border border-slate-300" /></div>
              <div><label class="font-bold text-slate-700 block mb-1">Phone Number *</label><input type="text" id="cand-phone" required class="w-full px-3 py-2 rounded-lg border border-slate-300" /></div>
              <div><label class="font-bold text-slate-700 block mb-1">Current / Target Role</label><input type="text" id="cand-role" class="w-full px-3 py-2 rounded-lg border border-slate-300" /></div>
              <div><label class="font-bold text-slate-700 block mb-1">Current Company</label><input type="text" id="cand-company" class="w-full px-3 py-2 rounded-lg border border-slate-300" /></div>
              <div><label class="font-bold text-slate-700 block mb-1">Total Experience (Years)</label><input type="number" step="0.5" id="cand-exp" value="2" class="w-full px-3 py-2 rounded-lg border border-slate-300" /></div>
              <div><label class="font-bold text-slate-700 block mb-1">Current CTC</label><input type="text" id="cand-cctc" placeholder="e.g. 6.5 LPA" class="w-full px-3 py-2 rounded-lg border border-slate-300" /></div>
              <div><label class="font-bold text-slate-700 block mb-1">Expected CTC</label><input type="text" id="cand-ectc" placeholder="e.g. 9.0 LPA" class="w-full px-3 py-2 rounded-lg border border-slate-300" /></div>
              <div><label class="font-bold text-slate-700 block mb-1">Notice Period</label><input type="text" id="cand-notice" value="30 Days" class="w-full px-3 py-2 rounded-lg border border-slate-300" /></div>
              <div><label class="font-bold text-slate-700 block mb-1">Current Location</label><input type="text" id="cand-location" placeholder="Noida / Delhi NCR" class="w-full px-3 py-2 rounded-lg border border-slate-300" /></div>
              <div class="sm:col-span-2"><label class="font-bold text-slate-700 block mb-1">Education</label><input type="text" id="cand-edu" class="w-full px-3 py-2 rounded-lg border border-slate-300" /></div>
              <div class="sm:col-span-2"><label class="font-bold text-slate-700 block mb-1">Extracted Skills (Comma Separated) *</label><input type="text" id="cand-skills" required class="w-full px-3 py-2 rounded-lg border border-slate-300" /></div>
              <div class="sm:col-span-2"><label class="font-bold text-slate-700 block mb-1">Professional Summary</label><textarea id="cand-summary" rows="2" class="w-full px-3 py-2 rounded-lg border border-slate-300"></textarea></div>
              <div class="sm:col-span-2"><label class="font-bold text-slate-700 block mb-1">Work History</label><textarea id="cand-history" rows="2" class="w-full px-3 py-2 rounded-lg border border-slate-300"></textarea></div>
              <div class="sm:col-span-2"><label class="font-bold text-slate-700 block mb-1">Auto-Assign to Active Job Opening (Optional)</label><select id="cand-job-assign" class="w-full px-3 py-2 rounded-lg border border-slate-300 bg-white"></select></div>
              <div class="sm:col-span-2 pt-2"><button type="submit" class="w-full py-3 rounded-xl bg-amber-500 hover:bg-amber-600 text-slate-950 font-extrabold text-xs shadow"><i class="fa-solid fa-database mr-1.5"></i> Save Candidate Record to MySQL Database</button></div>
            </form>
          </div>
        </div>

        <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
          <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-4">
            <h3 class="font-bold text-slate-900">Searchable MySQL Candidate Repository</h3>
            <input type="text" id="cand-search" oninput="renderCandidatesTable()" placeholder="Search by name, skill, role, or city..." class="px-3.5 py-2 rounded-xl border border-slate-300 text-xs w-64 focus:ring-2 focus:ring-amber-500 outline-none" />
          </div>
          <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
              <thead>
                <tr class="border-b border-slate-200 text-slate-500 uppercase">
                  <th class="py-2.5">Candidate</th>
                  <th class="py-2.5">Current Role & Exp</th>
                  <th class="py-2.5">Skills</th>
                  <th class="py-2.5">CTC / Notice</th>
                  <th class="py-2.5">Added By</th>
                  <th class="py-2.5 text-right">Actions</th>
                </tr>
              </thead>
              <tbody id="candidates-table-body" class="divide-y divide-slate-100"></tbody>
            </table>
          </div>
        </div>
      </section>

      <!-- TAB 3: PIPELINE -->
      <section id="tab-pipeline" class="tab-panel hidden space-y-5">
        <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-3">
          <div class="flex items-center gap-3">
            <label class="text-xs font-bold text-slate-700">Filter by Job Opening:</label>
            <select id="pipeline-job-filter" onchange="renderPipelineBoard()" class="px-3 py-2 rounded-xl border border-slate-300 text-xs bg-white font-semibold"></select>
          </div>
          <span class="text-xs text-slate-500">Click stage arrows on any card to update MySQL pipeline state immediately.</span>
        </div>
        <div id="kanban-board" class="grid grid-cols-1 md:grid-cols-3 xl:grid-cols-5 gap-4"></div>
      </section>

      <!-- TAB 4: MATCHER -->
      <section id="tab-matcher" class="tab-panel hidden space-y-6">
        <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
          <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
            <div class="flex-1">
              <label class="block text-xs font-bold text-slate-700 uppercase mb-1.5">Select Job Description (JD) from MySQL</label>
              <select id="matcher-job-select" onchange="runAIMatching()" class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm font-semibold bg-white"></select>
            </div>
            <button onclick="runAIMatching()" class="px-5 py-2.5 rounded-xl bg-slate-900 text-amber-400 font-bold text-xs hover:bg-slate-800">
              <i class="fa-solid fa-wand-magic-sparkles mr-1.5"></i> Recalculate AI Match Scores
            </button>
          </div>
          <div id="matcher-jd-preview" class="mt-4 p-4 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-700"></div>
        </div>
        <div id="matcher-results" class="grid grid-cols-1 md:grid-cols-2 gap-4"></div>
      </section>

      <!-- TAB 5: CV STUDIO -->
      <section id="tab-cvstudio" class="tab-panel hidden space-y-6">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
          <div class="lg:col-span-4 bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-4">
            <h3 class="font-bold text-slate-900">ATS Resume Formatter</h3>
            <div><label class="block text-xs font-bold text-slate-700 mb-1">Load Candidate from MySQL</label><select id="studio-cand-select" onchange="loadCandidateIntoStudio()" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs bg-white"></select></div>
            <div><label class="block text-xs font-bold text-slate-700 mb-1">Template Style</label><select id="studio-template" onchange="renderResumePreview()" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs bg-white"><option value="executive">Executive ATS Classic (Single Column)</option><option value="modern">Modern Structured Accent</option></select></div>
            <label class="flex items-center gap-2 text-xs font-semibold text-slate-700 cursor-pointer"><input type="checkbox" id="studio-branding" checked onchange="renderResumePreview()" class="rounded text-amber-500" /><span>Include "Presented by Akshu Career" Header</span></label>
            <div class="space-y-2.5 pt-2 border-t border-slate-100 text-xs">
              <input type="text" id="st-name" oninput="renderResumePreview()" placeholder="Full Name" class="w-full px-3 py-2 rounded-lg border border-slate-300" />
              <input type="text" id="st-role" oninput="renderResumePreview()" placeholder="Target Job Title" class="w-full px-3 py-2 rounded-lg border border-slate-300" />
              <input type="text" id="st-contact" oninput="renderResumePreview()" placeholder="Email | Phone | Location" class="w-full px-3 py-2 rounded-lg border border-slate-300" />
              <textarea id="st-summary" rows="3" oninput="renderResumePreview()" placeholder="Professional Summary" class="w-full px-3 py-2 rounded-lg border border-slate-300"></textarea>
              <textarea id="st-skills" rows="2" oninput="renderResumePreview()" placeholder="Core Competencies / Skills" class="w-full px-3 py-2 rounded-lg border border-slate-300"></textarea>
              <textarea id="st-history" rows="3" oninput="renderResumePreview()" placeholder="Work Experience" class="w-full px-3 py-2 rounded-lg border border-slate-300"></textarea>
              <input type="text" id="st-edu" oninput="renderResumePreview()" placeholder="Education & Certifications" class="w-full px-3 py-2 rounded-lg border border-slate-300" />
            </div>
            <button onclick="window.print()" class="w-full py-3 rounded-xl bg-amber-500 hover:bg-amber-600 text-slate-950 font-extrabold text-xs shadow"><i class="fa-solid fa-print mr-1.5"></i> Export / Print ATS PDF</button>
          </div>
          <div class="lg:col-span-8"><div id="resume-print-area" class="bg-white p-10 rounded-2xl border border-slate-300 shadow-md min-h-[780px] text-slate-900"></div></div>
        </div>
      </section>

      <!-- TAB 6: CLIENTS & JOBS -->
      <section id="tab-clients" class="tab-panel hidden space-y-6">
        <div id="manager-forms-grid" class="grid grid-cols-1 lg:grid-cols-2 gap-6">
          <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
            <h3 class="font-bold text-slate-900 mb-4">Add Corporate Client (MySQL)</h3>
            <form onsubmit="saveClientToMySQL(event)" class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs">
              <input type="text" id="cl-name" required placeholder="Company Name *" class="px-3 py-2 rounded-lg border border-slate-300" />
              <input type="text" id="cl-industry" required placeholder="Industry (e.g. IT, BFSI)" class="px-3 py-2 rounded-lg border border-slate-300" />
              <input type="text" id="cl-person" required placeholder="HR / Contact Person *" class="px-3 py-2 rounded-lg border border-slate-300" />
              <input type="email" id="cl-email" required placeholder="Contact Email *" class="px-3 py-2 rounded-lg border border-slate-300" />
              <input type="text" id="cl-phone" placeholder="Phone Number" class="px-3 py-2 rounded-lg border border-slate-300" />
              <input type="text" id="cl-city" placeholder="City (e.g. Noida)" class="px-3 py-2 rounded-lg border border-slate-300" />
              <button type="submit" class="sm:col-span-2 py-2.5 rounded-xl bg-slate-900 text-amber-400 font-bold">+ Save Client to MySQL</button>
            </form>
          </div>
          <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
            <h3 class="font-bold text-slate-900 mb-4">Post New Job Requirement (JD)</h3>
            <form onsubmit="saveJobToMySQL(event)" class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs">
              <select id="jb-client" required class="px-3 py-2 rounded-lg border border-slate-300 bg-white"></select>
              <input type="text" id="jb-title" required placeholder="Job Title (e.g. PHP Developer) *" class="px-3 py-2 rounded-lg border border-slate-300" />
              <input type="text" id="jb-location" required placeholder="Location (e.g. Greater Noida)" class="px-3 py-2 rounded-lg border border-slate-300" />
              <input type="text" id="jb-salary" placeholder="CTC Budget (e.g. 8-12 LPA)" class="px-3 py-2 rounded-lg border border-slate-300" />
              <input type="number" step="0.5" id="jb-minexp" value="2" placeholder="Min Exp (Yrs)" class="px-3 py-2 rounded-lg border border-slate-300" />
              <input type="number" step="0.5" id="jb-maxexp" value="6" placeholder="Max Exp (Yrs)" class="px-3 py-2 rounded-lg border border-slate-300" />
              <select id="jb-recruiter" class="sm:col-span-2 px-3 py-2 rounded-lg border border-slate-300 bg-white"></select>
              <input type="text" id="jb-skills" required placeholder="Required Skills (comma separated) *" class="sm:col-span-2 px-3 py-2 rounded-lg border border-slate-300" />
              <textarea id="jb-desc" rows="2" required placeholder="Detailed Job Description..." class="sm:col-span-2 px-3 py-2 rounded-lg border border-slate-300"></textarea>
              <button type="submit" class="sm:col-span-2 py-2.5 rounded-xl bg-amber-500 text-slate-950 font-extrabold">+ Publish Job Opening to MySQL</button>
            </form>
          </div>
        </div>
        <div id="recruiter-readonly-banner" class="hidden p-4 rounded-xl bg-amber-50 border border-amber-200 text-xs text-amber-900 font-semibold">
          <i class="fa-solid fa-lock mr-1.5"></i> Role Notice: Recruiters can view all active Clients and Job Descriptions below. Contact an Admin or Account Manager to add new clients or requisitions.
        </div>
        <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
          <h3 class="font-bold text-slate-900 mb-4">Active Client Requisitions</h3>
          <div id="jobs-list-grid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4"></div>
        </div>
      </section>

      <!-- TAB 7: USERS (ADMIN ONLY) -->
      <section id="tab-users" class="tab-panel hidden space-y-6">
        <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
          <h3 class="font-bold text-slate-900 mb-1">Create Staff Login Account</h3>
          <p class="text-xs text-slate-500 mb-4">Passwords are encrypted using PHP `PASSWORD_BCRYPT` inside MySQL `users` table.</p>
          <form onsubmit="createStaffUser(event)" class="grid grid-cols-1 sm:grid-cols-5 gap-3 text-xs">
            <input type="text" id="usr-name" required placeholder="Full Name *" class="px-3 py-2 rounded-lg border border-slate-300" />
            <input type="email" id="usr-email" required placeholder="Work Email *" class="px-3 py-2 rounded-lg border border-slate-300" />
            <input type="password" id="usr-pass" required placeholder="Password *" class="px-3 py-2 rounded-lg border border-slate-300" />
            <select id="usr-role" class="px-3 py-2 rounded-lg border border-slate-300 bg-white font-semibold">
              <option value="recruiter">Recruiter</option>
              <option value="manager">Account Manager</option>
              <option value="admin">System Admin</option>
            </select>
            <button type="submit" class="py-2 rounded-xl bg-slate-900 text-amber-400 font-bold">+ Create User</button>
          </form>
        </div>

        <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
          <h3 class="font-bold text-slate-900 mb-4">Registered Akshu Career Team Accounts</h3>
          <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
              <thead>
                <tr class="border-b border-slate-200 text-slate-500 uppercase">
                  <th class="py-2.5">Name</th>
                  <th class="py-2.5">Email</th>
                  <th class="py-2.5">Assigned Role</th>
                  <th class="py-2.5">Status</th>
                  <th class="py-2.5">Last Login</th>
                  <th class="py-2.5 text-right">Control</th>
                </tr>
              </thead>
              <tbody id="users-table-body" class="divide-y divide-slate-100"></tbody>
            </table>
          </div>
        </div>
      </section>

      <!-- TAB 8: CPANEL GUIDE -->
      <section id="tab-cpanel" class="tab-panel hidden space-y-6">
        <div class="bg-white p-6 lg:p-8 rounded-2xl border border-slate-200 shadow-sm space-y-5 text-sm text-slate-700">
          <div class="flex items-center gap-3 pb-4 border-b border-slate-200">
            <div class="w-10 h-10 rounded-xl bg-amber-100 text-amber-700 flex items-center justify-center font-bold text-lg"><i class="fa-solid fa-server"></i></div>
            <div>
              <h3 class="text-lg font-extrabold text-slate-900">cPanel + MySQL Production Deployment Guide</h3>
              <p class="text-xs text-slate-500">Deploy Akshu Career HRMS on any shared hosting or VPS with cPanel in under 5 minutes</p>
            </div>
          </div>
          <div class="grid grid-cols-1 md:grid-cols-2 gap-5 text-xs leading-relaxed">
            <div class="p-4 rounded-xl bg-slate-50 border border-slate-200">
              <h4 class="font-extrabold text-slate-900 text-sm mb-2">Step 1: Create MySQL Database in cPanel</h4>
              <ol class="list-decimal pl-4 space-y-1.5">
                <li>Log in to <strong>cPanel &rarr; MySQL&reg; Databases</strong>.</li>
                <li>Create a new database (e.g., <code>akshucar_hrms</code>).</li>
                <li>Create a MySQL User with a strong password (e.g., <code>akshucar_admin</code>).</li>
                <li>Under <strong>Add User To Database</strong>, select both and grant <strong>ALL PRIVILEGES</strong>.</li>
              </ol>
            </div>
            <div class="p-4 rounded-xl bg-slate-50 border border-slate-200">
              <h4 class="font-extrabold text-slate-900 text-sm mb-2">Step 2: Import <code>sql/database.sql</code></h4>
              <ol class="list-decimal pl-4 space-y-1.5">
                <li>Open <strong>cPanel &rarr; phpMyAdmin</strong>.</li>
                <li>Click your newly created database on the left sidebar.</li>
                <li>Go to the <strong>Import</strong> tab, choose <code>sql/database.sql</code>, and click <strong>Go</strong>.</li>
                <li>All 6 tables and demo roles will be created automatically.</li>
              </ol>
            </div>
            <div class="p-4 rounded-xl bg-slate-50 border border-slate-200">
              <h4 class="font-extrabold text-slate-900 text-sm mb-2">Step 3: Upload Files via File Manager</h4>
              <ol class="list-decimal pl-4 space-y-1.5">
                <li>Open <strong>cPanel &rarr; File Manager</strong> and navigate to <code>public_html</code> (or your subdomain folder).</li>
                <li>Upload and extract <code>DB.zip</code> containing <code>index.php</code> and <code>api/</code>.</li>
                <li>Ensure PHP version in <strong>MultiPHP Manager</strong> is <strong>PHP 8.1 or 8.2</strong> with <code>pdo_mysql</code> enabled.</li>
              </ol>
            </div>
            <div class="p-4 rounded-xl bg-slate-50 border border-slate-200">
              <h4 class="font-extrabold text-slate-900 text-sm mb-2">Step 4: Connect <code>api/db.php</code> & Enable SSL</h4>
              <ol class="list-decimal pl-4 space-y-1.5">
                <li>Edit <code>api/db.php</code> in File Manager and enter your cPanel <code>DB_NAME</code>, <code>DB_USER</code>, and <code>DB_PASS</code>.</li>
                <li>Run <strong>cPanel &rarr; SSL/TLS Status &rarr; Run AutoSSL</strong> so sessions remain encrypted over HTTPS.</li>
                <li>Sign in with <code>admin@akshucareer.com</code> / <code></code>.</li>
              </ol>
            </div>
          </div>
        </div>
      </section>
    </main>
  </div>

  <script>
    let STATE = { user: null, clients: [], jobs: [], candidates: [], applications: [], productivity: [], logs: [], users: [] };

    function showToast(msg, isError = false) {
      const t = document.getElementById('toast');
      const icon = document.getElementById('toast-icon');
      document.getElementById('toast-msg').textContent = msg;
      icon.className = isError ? 'fa-solid fa-triangle-exclamation text-red-400' : 'fa-solid fa-circle-check text-amber-400';
      t.classList.remove('hidden'); t.classList.add('flex');
      setTimeout(() => { t.classList.add('hidden'); t.classList.remove('flex'); }, 3200);
    }

    function openPwdModal() { document.getElementById('pwd-modal').classList.remove('hidden'); document.getElementById('pwd-modal').classList.add('flex'); }
    function closePwdModal() { document.getElementById('pwd-modal').classList.add('hidden'); document.getElementById('pwd-modal').classList.remove('flex'); }

    async function submitChangePassword(e) {
      e.preventDefault();
      const old_password = document.getElementById('cp-old').value;
      const new_password = document.getElementById('cp-new').value;
      const res = await fetch('api/auth.php?action=change_password', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ old_password, new_password })
      });
      const data = await res.json();
      if (data.status === 'success') {
        showToast(data.message);
        e.target.reset();
        closePwdModal();
      } else {
        showToast(data.message, true);
      }
    }

    function fillDemoLogin(email) {
      document.getElementById('login-email').value = email;
      document.getElementById('login-password').value = '';
    }

    async function checkSessionOnLoad() {
      try {
        const res = await fetch('api/auth.php?action=check');
        const data = await res.json();
        if (data.status === 'authenticated') { STATE.user = data.user; enterWorkspace(); }
      } catch (e) {}
    }

    async function handleLogin(e) {
      e.preventDefault();
      const errBox = document.getElementById('login-error');
      errBox.classList.add('hidden');
      const email = document.getElementById('login-email').value.trim();
      const password = document.getElementById('login-password').value;

      try {
        const res = await fetch('api/auth.php?action=login', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({ email, password })
        });
        const data = await res.json();
        if (data.status === 'success') {
          STATE.user = data.user;
          enterWorkspace();
          showToast(`Welcome back, ${data.user.full_name}`);
        } else {
          errBox.textContent = data.message || 'Authentication failed.';
          errBox.classList.remove('hidden');
        }
      } catch (err) {
        errBox.textContent = 'Cannot reach api/auth.php. Ensure this app is running on a PHP + MySQL server.';
        errBox.classList.remove('hidden');
      }
    }

    async function handleLogout() {
      await fetch('api/auth.php?action=logout');
      STATE.user = null;
      document.getElementById('app-shell').classList.add('hidden');
      document.getElementById('login-screen').classList.remove('hidden');
    }

    function enterWorkspace() {
      document.getElementById('login-screen').classList.add('hidden');
      document.getElementById('app-shell').classList.remove('hidden');
      const u = STATE.user;
      document.getElementById('nav-user-name').textContent = u.full_name;
      document.getElementById('nav-user-email').textContent = u.email;
      document.getElementById('nav-user-role').textContent = u.role.toUpperCase();

      const isAdmin = u.role === 'admin';
      const isManagerOrAdmin = (u.role === 'admin' || u.role === 'manager');
      document.getElementById('menu-users').classList.toggle('hidden', !isAdmin);
      document.getElementById('manager-forms-grid').classList.toggle('hidden', !isManagerOrAdmin);
      document.getElementById('recruiter-readonly-banner').classList.toggle('hidden', isManagerOrAdmin);
      loadBootstrapData(false);
    }

    async function loadBootstrapData(notify = false) {
      const res = await fetch('api/hrms.php?action=bootstrap');
      if (res.status === 401) { handleLogout(); return; }
      const data = await res.json();
      if (data.status === 'success') {
        STATE = { ...STATE, ...data };
        renderAllViews();
        if (notify) showToast('Synchronized with MySQL Database');
      }
    }

    function renderAllViews() {
      renderDashboard();
      populateSelectDropdowns();
      renderCandidatesTable();
      renderPipelineBoard();
      runAIMatching();
      loadCandidateIntoStudio();
      renderClientsAndJobs();
      if (STATE.user.role === 'admin') renderUsersTable();
    }

    function switchTab(tabId) {
      document.querySelectorAll('.tab-panel').forEach(p => p.classList.add('hidden'));
      document.getElementById(`tab-${tabId}`).classList.remove('hidden');
      document.querySelectorAll('.sidebar-link').forEach(btn => btn.classList.toggle('active', btn.dataset.tab === tabId));
      const titles = {
        dashboard: ['Recruitment Command Center', 'Live KPIs, conversion funnel & recruiter productivity from MySQL'],
        parser: ['AI CV Parser & Candidate Database', 'Extract structured resumes and store permanently in MySQL'],
        pipeline: ['End-to-End Candidate ATS Pipeline', 'Track candidates across Sourced, Screening, Interview, Offer & Joined'],
        matcher: ['AI-Based Candidate Matching', 'Weighted skill & experience scoring against client Job Descriptions'],
        cvstudio: ['ATS CV Creation & Formatting Studio', 'Generate clean, recruiter-branded ATS resumes for client submission'],
        clients: ['Clients & Job Openings', 'Manage hiring companies, fee terms & active job requisitions'],
        users: ['Staff & Role Access Control', 'Admin-only user provisioning and RBAC role assignments'],
        cpanel: ['cPanel + MySQL Deployment Guide', 'Complete production setup instructions for shared hosting / VPS']
      };
      document.getElementById('page-title').textContent = titles[tabId][0];
      document.getElementById('page-subtitle').textContent = titles[tabId][1];
    }

    function renderDashboard() {
      document.getElementById('kpi-candidates').textContent = STATE.candidates.length;
      document.getElementById('kpi-jobs').textContent = STATE.jobs.filter(j => j.status === 'open' || j.status === 'urgent').length;
      const activePipe = STATE.applications.filter(a => ['Sourced', 'Screening', 'Interview', 'Offer'].includes(a.stage));
      const joinedCount = STATE.applications.filter(a => a.stage === 'Joined').length;
      document.getElementById('kpi-pipeline').textContent = activePipe.length;
      document.getElementById('kpi-joined').textContent = joinedCount;
      const scores = STATE.applications.map(a => Number(a.ai_match_score || 0)).filter(s => s > 0);
      const avgMatch = scores.length ? Math.round(scores.reduce((a, b) => a + b, 0) / scores.length) : 0;
      document.getElementById('kpi-match').textContent = `${avgMatch}%`;

      const stages = ['Sourced', 'Screening', 'Interview', 'Offer', 'Joined'];
      const totalApps = Math.max(STATE.applications.length, 1);
      document.getElementById('funnel-bars').innerHTML = stages.map(st => {
        const count = STATE.applications.filter(a => a.stage === st).length;
        const pct = Math.round((count / totalApps) * 100);
        return `<div><div class="flex justify-between text-xs font-bold mb-1"><span>${st}</span><span class="text-slate-500">${count} (${pct}%)</span></div><div class="w-full h-2.5 bg-slate-100 rounded-full overflow-hidden"><div class="h-full bg-gradient-to-r from-amber-400 to-orange-500 rounded-full" style="width:${pct}%"></div></div></div>`;
      }).join('');

      document.getElementById('productivity-table').innerHTML = STATE.productivity.map(p => `
        <tr><td class="py-2.5 font-bold text-slate-900">${p.full_name}</td><td class="py-2.5 uppercase text-[10px] font-bold text-amber-700">${p.role}</td><td class="py-2.5 text-center font-semibold">${p.cvs_sourced}</td><td class="py-2.5 text-center font-semibold">${p.interviews}</td><td class="py-2.5 text-center font-semibold">${p.offers}</td><td class="py-2.5 text-center font-extrabold text-emerald-600">${p.joined}</td></tr>
      `).join('');

      document.getElementById('activity-feed').innerHTML = STATE.logs.map(l => `
        <div class="py-2.5 flex items-center justify-between gap-4"><div><span class="px-2 py-0.5 rounded bg-slate-100 text-slate-700 font-bold text-[10px] mr-2">${l.action_type}</span><span class="text-slate-800 font-medium">${l.description}</span></div><span class="text-[11px] text-slate-400 shrink-0">${l.created_at}</span></div>
      `).join('');
    }

    const SAMPLE_CVS = {
      fullstack: `Amitabh Verma\nEmail: amitabh.verma@example.com | Phone: +91-98112-77889 | Location: Noida, UP\nRole: Senior Full Stack Web Developer at Infowave Digital\nExperience: 5 Years | Current CTC: 11 LPA | Expected CTC: 15 LPA | Notice Period: 15 Days\nEducation: B.Tech in Information Technology - UPTU\nSummary: Full Stack Engineer with 5 years of experience architecting scalable PHP, MySQL, React.js, and REST API web applications for SaaS and FinTech clients.\nSkills: PHP, MySQL, React, JavaScript, Node.js, REST API, HTML, CSS, Git, Linux, cPanel\nWork History: Senior Software Developer at Infowave Digital (2022 - Present) | Web Developer at PixelTech India (2020 - 2022)`,
      sales: `Nidhi Saxena\nEmail: nidhi.saxena@example.com | Phone: +91-98711-88990 | Location: Gurugram, HR\nRole: Regional B2B Sales Manager at CloudServe India\nExperience: 6 Years | Current CTC: 10.5 LPA | Expected CTC: 14 LPA | Notice Period: 30 Days\nEducation: MBA in Sales & Marketing - Symbiosis\nSummary: Enterprise B2B sales leader specializing in SaaS account acquisition, key account management, CRM forecasting, and C-level negotiation across Delhi NCR.\nSkills: B2B Sales, Enterprise Sales, Key Account Management, CRM, Lead Generation, Negotiation, Revenue Growth\nWork History: Regional Sales Manager at CloudServe India (2021 - Present) | Business Development Manager at FinCore (2019 - 2021)`,
      hr: `Pooja Bansal\nEmail: pooja.bansal@example.com | Phone: +91-99580-11224 | Location: Greater Noida, UP\nRole: Senior HR Generalist at MetroBuild Corp\nExperience: 4 Years | Current CTC: 5.5 LPA | Expected CTC: 7.5 LPA | Notice Period: Immediate\nEducation: MBA Human Resources - GGSIPU\nSummary: Dedicated HR & Talent Acquisition professional experienced in end-to-end recruitment, employee onboarding, payroll coordination, and PF/ESIC statutory compliance.\nSkills: Recruitment, Onboarding, Payroll, Statutory Compliance, HR Policies, Attendance, Excel, Employee Engagement\nWork History: Senior HR Executive at MetroBuild Corp (2022 - Present) | HR Associate at PeopleFirst Staffing (2020 - 2022)`
    };

    function loadSampleResume(key) { document.getElementById('raw-cv-text').value = SAMPLE_CVS[key]; runAICVParser(); }

    function handleResumeFileUpload(e) {
      const file = e.target.files[0]; if (!file) return;
      const reader = new FileReader();
      reader.onload = ev => { document.getElementById('raw-cv-text').value = ev.target.result; runAICVParser(); };
      reader.readAsText(file);
    }

    function runAICVParser() {
      const text = document.getElementById('raw-cv-text').value.trim();
      if (!text) { showToast('Paste or upload resume text first.', true); return; }
      const lines = text.split('\n').map(l => l.trim()).filter(Boolean);
      const emailMatch = text.match(/[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}/);
      const phoneMatch = text.match(/(\+91[\-\s]?)?[6-9]\d{4}[\-\s]?\d{5}/);
      const expMatch = text.match(/(\d+(\.\d+)?)\s*\+?\s*(years|yrs)/i);
      const ctcMatch = text.match(/Current CTC:\s*([^\|\n]+)/i);
      const ectcMatch = text.match(/Expected CTC:\s*([^\|\n]+)/i);
      const noticeMatch = text.match(/Notice Period:\s*([^\|\n]+)/i);
      const locMatch = text.match(/Location:\s*([^\|\n]+)/i);
      const eduMatch = text.match(/Education:\s*([^\n]+)/i);
      const skillsMatch = text.match(/Skills:\s*([^\n]+)/i);
      const summaryMatch = text.match(/Summary:\s*([^\n]+)/i);
      const historyMatch = text.match(/Work History:\s*([^\n]+)/i);
      const roleLine = text.match(/Role:\s*([^\n]+)/i);

      document.getElementById('cand-name').value = lines[0].replace(/^Name:\s*/i, '');
      if (emailMatch) document.getElementById('cand-email').value = emailMatch[0];
      if (phoneMatch) document.getElementById('cand-phone').value = phoneMatch[0];
      if (expMatch) document.getElementById('cand-exp').value = expMatch[1];
      if (ctcMatch) document.getElementById('cand-cctc').value = ctcMatch[1].trim();
      if (ectcMatch) document.getElementById('cand-ectc').value = ectcMatch[1].trim();
      if (noticeMatch) document.getElementById('cand-notice').value = noticeMatch[1].trim();
      if (locMatch) document.getElementById('cand-location').value = locMatch[1].trim();
      if (eduMatch) document.getElementById('cand-edu').value = eduMatch[1].trim();
      if (summaryMatch) document.getElementById('cand-summary').value = summaryMatch[1].trim();
      if (historyMatch) document.getElementById('cand-history').value = historyMatch[1].trim();
      if (roleLine) {
        const parts = roleLine[1].split(/\s+at\s+/i);
        document.getElementById('cand-role').value = parts[0].trim();
        if (parts[1]) document.getElementById('cand-company').value = parts[1].trim();
      }
      if (skillsMatch) {
        document.getElementById('cand-skills').value = skillsMatch[1].trim();
      } else {
        const dictionary = ['PHP', 'MySQL', 'JavaScript', 'React', 'Node.js', 'REST API', 'HTML', 'CSS', 'Python', 'Java', 'Laravel', 'B2B Sales', 'Enterprise Sales', 'CRM', 'Negotiation', 'Recruitment', 'Payroll', 'Onboarding', 'Excel', 'Statutory Compliance'];
        const found = dictionary.filter(kw => new RegExp(`\\b${kw}\\b`, 'i').test(text));
        document.getElementById('cand-skills').value = found.join(', ');
      }
      showToast('AI Parser extracted candidate profile!');
    }

    async function saveCandidateToMySQL(e) {
      e.preventDefault();
      const payload = {
        full_name: document.getElementById('cand-name').value,
        email: document.getElementById('cand-email').value,
        phone: document.getElementById('cand-phone').value,
        current_role: document.getElementById('cand-role').value,
        current_company: document.getElementById('cand-company').value,
        total_experience: document.getElementById('cand-exp').value,
        current_ctc: document.getElementById('cand-cctc').value,
        expected_ctc: document.getElementById('cand-ectc').value,
        notice_period: document.getElementById('cand-notice').value,
        location: document.getElementById('cand-location').value,
        education: document.getElementById('cand-edu').value,
        skills: document.getElementById('cand-skills').value,
        summary: document.getElementById('cand-summary').value,
        work_history: document.getElementById('cand-history').value,
        raw_resume_text: document.getElementById('raw-cv-text').value,
        job_id: document.getElementById('cand-job-assign').value
      };
      const res = await fetch('api/hrms.php?action=add_candidate', {
        method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify(payload)
      });
      const data = await res.json();
      if (data.status === 'success') {
        showToast(data.message);
        document.getElementById('candidate-form').reset();
        document.getElementById('raw-cv-text').value = '';
        loadBootstrapData(false);
      } else { showToast(data.message, true); }
    }

    function renderCandidatesTable() {
      const q = (document.getElementById('cand-search')?.value || '').toLowerCase();
      const filtered = STATE.candidates.filter(c => `${c.full_name} ${c.current_role} ${c.skills} ${c.location} ${c.email}`.toLowerCase().includes(q));
      const canDelete = (STATE.user.role === 'admin' || STATE.user.role === 'manager');
      document.getElementById('candidates-table-body').innerHTML = filtered.map(c => `
        <tr class="hover:bg-slate-50">
          <td class="py-3"><p class="font-bold text-slate-900">${c.full_name}</p><p class="text-[11px] text-slate-500">${c.email} • ${c.phone}</p></td>
          <td class="py-3"><p class="font-semibold text-slate-800">${c.current_role || 'N/A'}</p><p class="text-[11px] text-slate-500">${c.total_experience} Yrs • ${c.location || 'NCR'}</p></td>
          <td class="py-3 max-w-xs"><div class="flex flex-wrap gap-1">${(c.skills || '').split(',').slice(0, 5).map(s => `<span class="px-2 py-0.5 rounded bg-slate-100 text-slate-700 text-[10px] font-semibold">${s.trim()}</span>`).join('')}</div></td>
          <td class="py-3"><p class="font-semibold">${c.expected_ctc || 'Negotiable'}</p><p class="text-[11px] text-amber-700 font-semibold">${c.notice_period}</p></td>
          <td class="py-3 text-slate-500">${c.added_by_name || 'System'}</td>
          <td class="py-3 text-right space-x-1.5">
            <button onclick="openInCVStudio(${c.id})" class="px-2.5 py-1 rounded-lg bg-amber-100 hover:bg-amber-200 text-amber-900 font-bold text-[11px]">Format CV</button>
            ${canDelete ? `<button onclick="deleteCandidate(${c.id})" class="px-2 py-1 rounded-lg bg-red-50 hover:bg-red-100 text-red-600 text-[11px]"><i class="fa-solid fa-trash"></i></button>` : ''}
          </td>
        </tr>
      `).join('');
    }

    async function deleteCandidate(id) {
      if (!confirm('Delete this candidate permanently from MySQL?')) return;
      const res = await fetch('api/hrms.php?action=delete_candidate', {
        method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify({ id })
      });
      const data = await res.json();
      if (data.status === 'success') { showToast(data.message); loadBootstrapData(false); }
    }

    function renderPipelineBoard() {
      const jobFilter = document.getElementById('pipeline-job-filter').value;
      const stages = ['Sourced', 'Screening', 'Interview', 'Offer', 'Joined'];
      const apps = jobFilter === 'all' ? STATE.applications : STATE.applications.filter(a => String(a.job_id) === String(jobFilter));
      document.getElementById('kanban-board').innerHTML = stages.map((stage, idx) => {
        const items = apps.filter(a => a.stage === stage);
        const prevStage = idx > 0 ? stages[idx - 1] : null;
        const nextStage = idx < stages.length - 1 ? stages[idx + 1] : null;
        return `
          <div class="bg-slate-100/80 p-3.5 rounded-2xl border border-slate-200 kanban-col flex flex-col">
            <div class="flex items-center justify-between mb-3 pb-2 border-b border-slate-200"><span class="font-extrabold text-xs uppercase tracking-wider text-slate-800">${stage}</span><span class="px-2 py-0.5 rounded-full bg-white text-slate-900 font-extrabold text-xs border border-slate-200">${items.length}</span></div>
            <div class="space-y-3 flex-1">
              ${items.map(app => `
                <div class="bg-white p-3.5 rounded-xl border border-slate-200 shadow-sm space-y-2">
                  <div class="flex items-start justify-between gap-2"><div><p class="font-bold text-slate-900 text-xs">${app.candidate_name}</p><p class="text-[11px] text-slate-500">${app.job_title}</p></div><span class="px-2 py-0.5 rounded-md bg-emerald-50 text-emerald-700 border border-emerald-200 font-extrabold text-[10px]">${app.ai_match_score}%</span></div>
                  <p class="text-[11px] text-slate-600"><i class="fa-solid fa-building text-slate-400 mr-1"></i>${app.client_name}</p>
                  <p class="text-[10px] text-slate-500 italic bg-slate-50 p-2 rounded-lg">${app.recruiter_notes || 'No remarks yet'}</p>
                  <div class="flex items-center justify-between pt-1.5 border-t border-slate-100">
                    ${prevStage ? `<button onclick="moveStage(${app.id}, '${prevStage}')" class="px-2 py-1 rounded bg-slate-100 hover:bg-slate-200 text-[10px] font-bold text-slate-700">&larr; ${prevStage}</button>` : '<span></span>'}
                    ${nextStage ? `<button onclick="moveStage(${app.id}, '${nextStage}')" class="px-2 py-1 rounded bg-amber-500 hover:bg-amber-600 text-[10px] font-extrabold text-slate-950">${nextStage} &rarr;</button>` : '<span class="text-[10px] font-extrabold text-emerald-600"><i class="fa-solid fa-check-double"></i> Hired</span>'}
                  </div>
                </div>
              `).join('')}
            </div>
          </div>`;
      }).join('');
    }

    async function moveStage(appId, newStage) {
      const res = await fetch('api/hrms.php?action=update_stage', {
        method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify({ id: appId, stage: newStage })
      });
      const data = await res.json();
      if (data.status === 'success') { showToast(data.message); loadBootstrapData(false); }
    }

    function runAIMatching() {
      const jobId = document.getElementById('matcher-job-select').value;
      const job = STATE.jobs.find(j => String(j.id) === String(jobId));
      if (!job) return;
      document.getElementById('matcher-jd-preview').innerHTML = `
        <div class="flex flex-wrap items-center justify-between gap-2 mb-1"><strong class="text-slate-900 text-sm">${job.title} — ${job.client_name}</strong><span class="px-2.5 py-0.5 rounded-full bg-amber-100 text-amber-900 font-bold">Exp: ${job.min_exp}–${job.max_exp} Yrs | CTC: ${job.salary_range}</span></div>
        <p class="text-slate-600 mb-2">${job.jd_description}</p>
        <p><strong class="text-slate-800">Required Skills:</strong> ${job.required_skills}</p>
      `;
      const reqSkills = (job.required_skills || '').split(',').map(s => s.trim().toLowerCase()).filter(Boolean);
      const ranked = STATE.candidates.map(cand => {
        const candSkills = (cand.skills || '').split(',').map(s => s.trim().toLowerCase()).filter(Boolean);
        const matched = reqSkills.filter(rs => candSkills.some(cs => cs.includes(rs) || rs.includes(cs)));
        const missing = reqSkills.filter(rs => !matched.includes(rs));
        const skillScore = reqSkills.length ? (matched.length / reqSkills.length) * 65 : 50;
        const exp = parseFloat(cand.total_experience || 0);
        const expScore = (exp >= parseFloat(job.min_exp) && exp <= parseFloat(job.max_exp) + 2) ? 25 : (exp >= parseFloat(job.min_exp) - 1 ? 15 : 5);
        const locScore = (cand.location && job.location && job.location.toLowerCase().includes(cand.location.toLowerCase().split(',')[0])) ? 10 : 5;
        const totalScore = Math.min(99, Math.round(skillScore + expScore + locScore));
        return { cand, totalScore, matched, missing };
      }).sort((a, b) => b.totalScore - a.totalScore);

      document.getElementById('matcher-results').innerHTML = ranked.map(item => `
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm flex flex-col justify-between space-y-3">
          <div>
            <div class="flex items-start justify-between gap-3"><div><h4 class="font-extrabold text-slate-900 text-sm">${item.cand.full_name}</h4><p class="text-xs text-slate-500">${item.cand.current_role || 'Candidate'} • ${item.cand.total_experience} Yrs • ${item.cand.location || 'NCR'}</p></div><span class="px-3 py-1 rounded-xl font-extrabold text-xs ${item.totalScore >= 75 ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800'}">${item.totalScore}% Match</span></div>
            <div class="mt-3 space-y-1.5 text-[11px]">
              <div><span class="font-bold text-emerald-700">Matched: </span>${item.matched.length ? item.matched.map(m => `<span class="px-2 py-0.5 rounded bg-emerald-50 text-emerald-700 border border-emerald-200 mr-1">${m}</span>`).join('') : '<span class="text-slate-400">None</span>'}</div>
              <div><span class="font-bold text-rose-600">Skill Gaps: </span>${item.missing.length ? item.missing.map(m => `<span class="px-2 py-0.5 rounded bg-rose-50 text-rose-600 border border-rose-200 mr-1">${m}</span>`).join('') : '<span class="text-emerald-600 font-semibold">Zero Skill Gaps!</span>'}</div>
            </div>
          </div>
          <div class="pt-3 border-t border-slate-100 flex items-center justify-between">
            <span class="text-[11px] text-slate-500">Notice: <strong>${item.cand.notice_period}</strong> | Exp CTC: <strong>${item.cand.expected_ctc || 'N/A'}</strong></span>
            <button onclick="shortlistToPipeline(${item.cand.id}, ${job.id}, ${item.totalScore})" class="px-3.5 py-1.5 rounded-xl bg-slate-900 hover:bg-amber-500 hover:text-slate-950 text-white font-bold text-xs transition">+ Shortlist to Pipeline</button>
          </div>
        </div>
      `).join('');
    }

    async function shortlistToPipeline(candId, jobId, score) {
      const res = await fetch('api/hrms.php?action=assign_pipeline', {
        method: 'POST', headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ candidate_id: candId, job_id: jobId, stage: 'Screening', ai_match_score: score, recruiter_notes: `Shortlisted via AI Matcher (${score}% JD alignment)` })
      });
      const data = await res.json();
      if (data.status === 'success') { showToast(data.message); loadBootstrapData(false); }
    }

    function openInCVStudio(candId) { switchTab('cvstudio'); document.getElementById('studio-cand-select').value = candId; loadCandidateIntoStudio(); }

    function loadCandidateIntoStudio() {
      const id = document.getElementById('studio-cand-select').value;
      const c = STATE.candidates.find(x => String(x.id) === String(id)) || STATE.candidates[0];
      if (!c) return;
      document.getElementById('st-name').value = c.full_name || '';
      document.getElementById('st-role').value = c.current_role || '';
      document.getElementById('st-contact').value = `${c.email || ''} | ${c.phone || ''} | ${c.location || ''} | Exp: ${c.total_experience} Yrs`;
      document.getElementById('st-summary').value = c.summary || '';
      document.getElementById('st-skills').value = c.skills || '';
      document.getElementById('st-history').value = c.work_history || '';
      document.getElementById('st-edu').value = c.education || '';
      renderResumePreview();
    }

    function renderResumePreview() {
      const style = document.getElementById('studio-template').value;
      const branded = document.getElementById('studio-branding').checked;
      const name = document.getElementById('st-name').value;
      const role = document.getElementById('st-role').value;
      const contact = document.getElementById('st-contact').value;
      const summary = document.getElementById('st-summary').value;
      const skills = document.getElementById('st-skills').value;
      const history = document.getElementById('st-history').value;
      const edu = document.getElementById('st-edu').value;
      const accent = style === 'modern' ? 'border-l-4 border-amber-500 pl-4' : 'border-b-2 border-slate-900 pb-3';
      document.getElementById('resume-print-area').innerHTML = `
        ${branded ? `<div class="flex justify-between items-center text-[10px] uppercase tracking-widest text-amber-700 font-extrabold pb-3 mb-5 border-b border-amber-200"><span>Candidate Profile Presented By Akshu Career</span><span>ATS-Verified Format</span></div>` : ''}
        <div class="${accent} mb-5"><h1 class="text-2xl font-extrabold uppercase tracking-tight text-slate-900">${name}</h1><p class="text-sm font-bold text-amber-700 mt-0.5">${role}</p><p class="text-xs text-slate-600 mt-1">${contact}</p></div>
        <div class="space-y-4 text-xs leading-relaxed">
          <div><h2 class="font-extrabold uppercase tracking-wider text-slate-900 border-b border-slate-200 pb-1 mb-1.5">Professional Summary</h2><p class="text-slate-700">${summary}</p></div>
          <div><h2 class="font-extrabold uppercase tracking-wider text-slate-900 border-b border-slate-200 pb-1 mb-1.5">Core Skills & Competencies</h2><p class="text-slate-800 font-medium">${skills}</p></div>
          <div><h2 class="font-extrabold uppercase tracking-wider text-slate-900 border-b border-slate-200 pb-1 mb-1.5">Work Experience</h2><p class="text-slate-700 whitespace-pre-line">${history}</p></div>
          <div><h2 class="font-extrabold uppercase tracking-wider text-slate-900 border-b border-slate-200 pb-1 mb-1.5">Education & Qualifications</h2><p class="text-slate-700">${edu}</p></div>
        </div>
      `;
    }

    async function saveClientToMySQL(e) {
      e.preventDefault();
      const payload = {
        company_name: document.getElementById('cl-name').value,
        industry: document.getElementById('cl-industry').value,
        contact_person: document.getElementById('cl-person').value,
        contact_email: document.getElementById('cl-email').value,
        contact_phone: document.getElementById('cl-phone').value,
        city: document.getElementById('cl-city').value
      };
      const res = await fetch('api/hrms.php?action=add_client', { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify(payload) });
      const data = await res.json();
      if (data.status === 'success') { showToast(data.message); e.target.reset(); loadBootstrapData(false); } else { showToast(data.message, true); }
    }

    async function saveJobToMySQL(e) {
      e.preventDefault();
      const payload = {
        client_id: document.getElementById('jb-client').value,
        title: document.getElementById('jb-title').value,
        location: document.getElementById('jb-location').value,
        salary_range: document.getElementById('jb-salary').value,
        min_exp: document.getElementById('jb-minexp').value,
        max_exp: document.getElementById('jb-maxexp').value,
        assigned_recruiter_id: document.getElementById('jb-recruiter').value,
        required_skills: document.getElementById('jb-skills').value,
        jd_description: document.getElementById('jb-desc').value,
        status: 'open'
      };
      const res = await fetch('api/hrms.php?action=add_job', { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify(payload) });
      const data = await res.json();
      if (data.status === 'success') { showToast(data.message); e.target.reset(); loadBootstrapData(false); } else { showToast(data.message, true); }
    }

    function renderClientsAndJobs() {
      document.getElementById('jobs-list-grid').innerHTML = STATE.jobs.map(j => `
        <div class="p-4 rounded-xl border border-slate-200 bg-slate-50/60 space-y-2">
          <div class="flex items-start justify-between"><span class="px-2 py-0.5 rounded text-[10px] font-extrabold uppercase bg-amber-100 text-amber-900">${j.client_name}</span><span class="text-[11px] font-bold text-emerald-700">${j.applicants_count} in Pipeline</span></div>
          <h4 class="font-extrabold text-slate-900 text-sm">${j.title}</h4>
          <p class="text-xs text-slate-600">${j.location} • ${j.min_exp}-${j.max_exp} Yrs • ${j.salary_range}</p>
          <p class="text-[11px] text-slate-500 line-clamp-2">${j.jd_description}</p>
          <p class="text-[10px] text-slate-500 pt-1 border-t border-slate-200">Assigned Recruiter: <strong>${j.recruiter_name || 'Unassigned'}</strong></p>
        </div>
      `).join('');
    }

    async function createStaffUser(e) {
      e.preventDefault();
      const payload = { full_name: document.getElementById('usr-name').value, email: document.getElementById('usr-email').value, password: document.getElementById('usr-pass').value, role: document.getElementById('usr-role').value };
      const res = await fetch('api/hrms.php?action=add_user', { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify(payload) });
      const data = await res.json();
      if (data.status === 'success') { showToast(data.message); e.target.reset(); loadBootstrapData(false); } else { showToast(data.message, true); }
    }

    async function toggleUserStatus(id) {
      const res = await fetch('api/hrms.php?action=toggle_user_status', { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify({ id }) });
      const data = await res.json();
      if (data.status === 'success') { showToast(data.message); loadBootstrapData(false); } else { showToast(data.message, true); }
    }

    function renderUsersTable() {
      document.getElementById('users-table-body').innerHTML = STATE.users.map(u => `
        <tr>
          <td class="py-3 font-bold text-slate-900">${u.full_name}</td>
          <td class="py-3 text-slate-600">${u.email}</td>
          <td class="py-3"><span class="px-2 py-0.5 rounded bg-amber-100 text-amber-900 font-extrabold uppercase text-[10px]">${u.role}</span></td>
          <td class="py-3"><span class="px-2 py-0.5 rounded text-[10px] font-bold ${u.status === 'active' ? 'bg-emerald-100 text-emerald-700' : 'bg-red-100 text-red-700'}">${u.status}</span></td>
          <td class="py-3 text-slate-400">${u.last_login || 'Never'}</td>
          <td class="py-3 text-right"><button onclick="toggleUserStatus(${u.id})" class="px-2.5 py-1 rounded-lg border border-slate-300 hover:bg-slate-100 font-bold text-[11px]">${u.status === 'active' ? 'Deactivate' : 'Activate'}</button></td>
        </tr>
      `).join('');
    }

    function populateSelectDropdowns() {
      const jobOpts = STATE.jobs.map(j => `<option value="${j.id}">${j.title} (${j.client_name})</option>`).join('');
      document.getElementById('cand-job-assign').innerHTML = `<option value="">-- Store in Central Candidate Database Only --</option>` + jobOpts;
      document.getElementById('pipeline-job-filter').innerHTML = `<option value="all">All Active Job Openings</option>` + jobOpts;
      document.getElementById('matcher-job-select').innerHTML = jobOpts;
      document.getElementById('studio-cand-select').innerHTML = STATE.candidates.map(c => `<option value="${c.id}">${c.full_name} — ${c.current_role || 'Candidate'}</option>`).join('');
      document.getElementById('jb-client').innerHTML = STATE.clients.map(c => `<option value="${c.id}">${c.company_name}</option>`).join('');
      document.getElementById('jb-recruiter').innerHTML = STATE.users.map(u => `<option value="${u.id}">Assign Recruiter: ${u.full_name} (${u.role})</option>`).join('');
    }

    checkSessionOnLoad();
  </script>
</body>
</html>
