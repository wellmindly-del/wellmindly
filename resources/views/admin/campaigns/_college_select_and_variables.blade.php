

<div class="section-divider">
    Select University / College
    <span style="font-size:.7rem;color:#9ca3af;font-weight:400;text-transform:none;letter-spacing:0;">
        — Students will be added to the recipients list
    </span>
</div>

<div class="form-group" id="collegeSelectGroup">
    <label class="form-label">Choose College / University</label>

    {{-- College Dropdown --}}
    <div class="college-select-wrapper" id="collegeSelectWrapper">
        <div class="college-trigger" id="collegeTrigger" onclick="toggleCollegeDropdown()">
            <svg style="width:15px;height:15px;color:#9ca3af;flex-shrink:0;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-2 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
            </svg>
            <span id="collegeLabel" style="flex:1;color:#9ca3af;font-size:var(--base-size);">-- Select College / University --</span>
            <svg id="collegeChevron" style="width:14px;height:14px;color:#9ca3af;transition:transform .2s;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
            </svg>
        </div>

        <div class="college-dropdown" id="collegeDropdown">
            <div style="padding:.4rem .6rem;border-bottom:1px solid #f3f4f6;background:#fafafa;">
                <input type="text" id="collegeSearch"
                       placeholder="Search college..."
                       oninput="filterColleges(this.value)"
                       style="width:100%;border:1.5px solid #e5e7eb;border-radius:.375rem;padding:.35rem .75rem .35rem 1.85rem;font-size:var(--base-size);outline:none;box-sizing:border-box;background:#fff url('data:image/svg+xml,%3Csvg xmlns=%27http://www.w3.org/2000/svg%27 fill=%27none%27 viewBox=%270 0 24 24%27 stroke=%27%239ca3af%27%3E%3Cpath stroke-linecap=%27round%27 stroke-linejoin=%27round%27 stroke-width=%272%27 d=%27M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z%27/%3E%3C/svg%3E') no-repeat .4rem center / 13px;">
            </div>
            <div id="collegeList" style="max-height:180px;overflow-y:auto;">
                @foreach($colleges as $college)
                <div class="college-option"
                     data-id="{{ $college->id }}"
                     data-name="{{ $college->college_name }}"
                     onclick="selectCollege({{ $college->id }}, '{{ addslashes($college->college_name) }}')">
                    <svg style="width:13px;height:13px;color:#9ca3af;flex-shrink:0;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-2 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                    </svg>
                    <span>{{ $college->college_name }}</span>
                    @if($college->short_name)
                        <span style="margin-left:auto;font-size:.65rem;color:#9ca3af;background:#f3f4f6;padding:1px 6px;border-radius:999px;">{{ $college->short_name }}</span>
                    @endif
                </div>
                @endforeach
                <div id="collegeNoResult" style="display:none;padding:.75rem;text-align:center;color:#9ca3af;font-size:.75rem;font-style:italic;">No college found</div>
            </div>
        </div>
    </div>

    {{-- Students from selected college --}}
    <div id="collegeStudentsPanel" style="display:none;margin-top:.75rem;">
        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:.375rem;">
            <label class="form-label" style="margin:0;">
                Students from <span id="selectedCollegeName" style="color:var(--primary-cyan);"></span>
            </label>
            <div style="display:flex;gap:.5rem;align-items:center;">
                <span id="collegeStudentCount" style="background:#ede9fe;color:#5b21b6;padding:2px 10px;border-radius:999px;font-size:.7rem;font-weight:600;">0 students</span>
                <button type="button" onclick="selectAllCollegeStudents()" class="select-action-btn">Select All</button>
                <span style="color:#d1d5db;">|</span>
                <button type="button" onclick="deselectAllCollegeStudents()" class="select-action-btn">Deselect All</button>
            </div>
        </div>

        <div class="user-select-wrapper">
            <div class="user-search-box">
                <input type="text" id="collegeStudentSearch" class="user-search-input"
                       placeholder="Search students..."
                       oninput="filterCollegeStudents(this.value)">
            </div>
            <div class="user-list" id="collegeStudentList" style="max-height:160px;">
                {{-- Filled dynamically via AJAX --}}
            </div>
        </div>
        <p style="font-size:.7rem;color:#9ca3af;margin-top:.375rem;">
            <svg style="width:12px;height:12px;display:inline;vertical-align:middle;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            Greyed out students are already in the recipients list below.
        </p>
    </div>

    {{-- Loading state --}}
    <div id="collegeStudentLoading" style="display:none;padding:.75rem;text-align:center;">
        <svg style="width:20px;height:20px;animation:spin .6s linear infinite;color:var(--primary-cyan);margin:0 auto;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
        </svg>
        <p style="font-size:.75rem;color:#9ca3af;margin-top:.25rem;">Loading students...</p>
    </div>
</div>

{{-- ═══════════════════════════════════════════
     SECTION: DYNAMIC VARIABLES PANEL
═══════════════════════════════════════════ --}}
<div class="section-divider" style="margin-top:1.5rem;">
    Dynamic Variables
    <span style="font-size:.7rem;color:#9ca3af;font-weight:400;text-transform:none;letter-spacing:0;">
        — Click to copy, then paste into your mail template
    </span>
</div>

<div class="vars-panel">
    <div class="vars-intro">
        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width:14px;height:14px;color:#06b6d4;flex-shrink:0;">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
        </svg>
        <span>These variables will be replaced with actual data when the email is sent. Click any variable to copy it.</span>
    </div>

    <div class="vars-grid">

        {{-- User Variables --}}
        <div class="var-group">
            <div class="var-group-title">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width:12px;height:12px;">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                </svg>
                User / Student
            </div>
            <div class="var-chips">
                @verbatim
                <button type="button" class="var-chip" onclick="copyVar(this)" data-var="{{user_name}}">
                    <code>{{user_name}}</code>
                    <span class="var-desc">Full name</span>
                </button>
                <button type="button" class="var-chip" onclick="copyVar(this)" data-var="{{user_email}}">
                    <code>{{user_email}}</code>
                    <span class="var-desc">Email address</span>
                </button>
                <button type="button" class="var-chip" onclick="copyVar(this)" data-var="{{user_phone}}">
                    <code>{{user_phone}}</code>
                    <span class="var-desc">Phone number</span>
                </button>
                @endverbatim
            </div>
        </div>

        {{-- Campaign Variables --}}
        <div class="var-group">
            <div class="var-group-title">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width:12px;height:12px;">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6"/>
                </svg>
                Campaign
            </div>
            <div class="var-chips">
                @verbatim
                <button type="button" class="var-chip" onclick="copyVar(this)" data-var="{{campaign_name}}">
                    <code>{{campaign_name}}</code>
                    <span class="var-desc">Campaign name</span>
                </button>
                <button type="button" class="var-chip" onclick="copyVar(this)" data-var="{{campaign_subject}}">
                    <code>{{campaign_subject}}</code>
                    <span class="var-desc">Mail subject</span>
                </button>
                <button type="button" class="var-chip" onclick="copyVar(this)" data-var="{{campaign_start_date}}">
                    <code>{{campaign_start_date}}</code>
                    <span class="var-desc">Start date</span>
                </button>
                <button type="button" class="var-chip" onclick="copyVar(this)" data-var="{{campaign_end_date}}">
                    <code>{{campaign_end_date}}</code>
                    <span class="var-desc">End date</span>
                </button>
                @endverbatim
            </div>
        </div>

        {{-- App Variables --}}
        <div class="var-group">
            <div class="var-group-title">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width:12px;height:12px;">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9"/>
                </svg>
                App / System
            </div>
            <div class="var-chips">
                @verbatim
                <button type="button" class="var-chip" onclick="copyVar(this)" data-var="{{app_name}}">
                    <code>{{app_name}}</code>
                    <span class="var-desc">App name</span>
                </button>
                <button type="button" class="var-chip" onclick="copyVar(this)" data-var="{{app_url}}">
                    <code>{{app_url}}</code>
                    <span class="var-desc">Website URL</span>
                </button>
                <button type="button" class="var-chip" onclick="copyVar(this)" data-var="{{current_date}}">
                    <code>{{current_date}}</code>
                    <span class="var-desc">Today's date</span>
                </button>
                <button type="button" class="var-chip" onclick="copyVar(this)" data-var="{{current_year}}">
                    <code>{{current_year}}</code>
                    <span class="var-desc">Current year</span>
                </button>
                @endverbatim
            </div>
        </div>

        {{-- Unsubscribe --}}
        <div class="var-group">
            <div class="var-group-title">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width:12px;height:12px;">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636"/>
                </svg>
                Links
            </div>
            <div class="var-chips">
                @verbatim

                <button type="button" class="var-chip" onclick="copyVar(this)" data-var="{{login_url}}">
                    <code>{{login_url}}</code>
                    <span class="var-desc">Login page URL</span>
                </button>
                @endverbatim
            </div>
        </div>

    </div>

    {{-- Copied toast --}}
    <div id="copiedToast" style="display:none;margin-top:.5rem;padding:.375rem .75rem;background:#dcfce7;color:#166534;border-radius:.375rem;font-size:.75rem;font-weight:500;width:fit-content;">
        ✓ Copied to clipboard!
    </div>
</div>

{{-- ═══════════════════════════════════════════
     STYLES for College Select + Vars Panel
═══════════════════════════════════════════ --}}
<style>
/* College Select */
.college-select-wrapper {
    border: 1.5px solid #d1d5db; border-radius: .5rem;
    overflow: visible; position: relative;
    transition: border-color .2s;
}
.college-select-wrapper.open {
    border-color: var(--primary-cyan);
    box-shadow: 0 0 0 3px rgba(6,182,212,.12);
}
.college-trigger {
    display: flex; align-items: center; gap: .5rem;
    padding: .55rem .75rem; cursor: pointer; user-select: none;
    min-height: 38px; background: #fff; border-radius: .5rem;
    font-size: var(--base-size);
}
.college-trigger:hover { background: #f9fafb; }
.college-dropdown {
    display: none; position: absolute; top: calc(100% + 3px);
    left: 0; right: 0; background: #fff;
    border: 1.5px solid var(--primary-cyan);
    border-radius: .5rem;
    box-shadow: 0 12px 30px rgba(0,0,0,.15);
    z-index: 999; overflow: hidden;
}
.college-select-wrapper.open .college-dropdown { display: block; }
.college-option {
    display: flex; align-items: center; gap: .5rem;
    padding: .45rem .75rem; cursor: pointer;
    font-size: var(--base-size); color: #374151;
    transition: background .12s;
    border-bottom: 1px solid #f9fafb;
}
.college-option:last-child { border-bottom: none; }
.college-option:hover { background: #ecfeff; color: #0891b2; }
.college-option.active { background: linear-gradient(135deg,#06b6d4,#0891b2); color: #fff; }
.college-option.active svg { color: #fff !important; }
.college-option.active span:last-child { background: rgba(255,255,255,.25); color: #fff; }

/* College student in list — disabled style */
.user-item.college-student-item.already-selected {
    opacity: .5; cursor: not-allowed; background: #f9fafb !important;
}
.user-item.college-student-item.already-selected input[type="checkbox"] {
    cursor: not-allowed;
}
.already-tag {
    font-size: .62rem; background: #fef3c7; color: #92400e;
    padding: 1px 6px; border-radius: 999px; margin-left: auto; flex-shrink: 0;
    font-weight: 600;
}

/* Dynamic Variables Panel */
.vars-panel {
    background: #f8fafc;
    border: 1.5px solid #e5e7eb;
    border-radius: .5rem;
    padding: .875rem 1rem;
    margin-bottom: 1rem;
}
.vars-intro {
    display: flex; align-items: flex-start; gap: .4rem;
    font-size: .75rem; color: #6b7280; margin-bottom: .75rem;
    line-height: 1.5;
}
.vars-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: .75rem;
}
.var-group {
    background: #fff;
    border: 1px solid #e5e7eb;
    border-radius: .375rem;
    padding: .625rem .75rem;
}
.var-group-title {
    display: flex; align-items: center; gap: .3rem;
    font-size: .7rem; font-weight: 700; color: #374151;
    text-transform: uppercase; letter-spacing: .04em;
    margin-bottom: .5rem;
}
.var-chips { display: flex; flex-wrap: wrap; gap: .375rem; }
.var-chip {
    display: inline-flex; align-items: center; gap: .375rem;
    padding: .3rem .6rem;
    background: #fff;
    border: 1.5px solid #d1d5db;
    border-radius: .375rem;
    cursor: pointer;
    transition: all .15s;
    font-family: inherit;
}
.var-chip:hover {
    border-color: var(--primary-cyan);
    background: #ecfeff;
    transform: translateY(-1px);
    box-shadow: 0 2px 6px rgba(6,182,212,.15);
}
.var-chip:active { transform: translateY(0); }
.var-chip.copied {
    border-color: #22c55e;
    background: #dcfce7;
}
.var-chip code {
    font-family: 'Courier New', monospace;
    font-size: .68rem;
    color: #0891b2;
    font-weight: 600;
}
.var-chip.copied code { color: #166534; }
.var-desc {
    font-size: .62rem;
    color: #9ca3af;
    border-left: 1px solid #e5e7eb;
    padding-left: .375rem;
    line-height: 1;
}

@keyframes spin { to { transform: rotate(360deg); } }

@media (max-width: 640px) {
    .vars-grid { grid-template-columns: 1fr; }
}
</style>


<script>
/* ─────────────────────────────────────────
   College Dropdown Toggle
───────────────────────────────────────── */
function toggleCollegeDropdown() {
    const wrapper = document.getElementById('collegeSelectWrapper');
    const chevron = document.getElementById('collegeChevron');
    const isOpen  = wrapper.classList.contains('open');

    if (isOpen) {
        wrapper.classList.remove('open');
        chevron.style.transform = '';
    } else {
        wrapper.classList.add('open');
        chevron.style.transform = 'rotate(180deg)';
        document.getElementById('collegeSearch').focus();
    }
}

// Close dropdown on outside click
document.addEventListener('click', function(e) {
    const wrapper = document.getElementById('collegeSelectWrapper');
    if (wrapper && !wrapper.contains(e.target)) {
        wrapper.classList.remove('open');
        document.getElementById('collegeChevron').style.transform = '';
    }
});

/* ─────────────────────────────────────────
   Filter college list
───────────────────────────────────────── */
function filterColleges(q) {
    const term = q.toLowerCase().trim();
    let found  = false;
    document.querySelectorAll('#collegeList .college-option').forEach(el => {
        const match = el.dataset.name.toLowerCase().includes(term);
        el.style.display = match ? 'flex' : 'none';
        if (match) found = true;
    });
    document.getElementById('collegeNoResult').style.display = found ? 'none' : 'block';
}

/* ─────────────────────────────────────────
   Select a college → load students via AJAX
───────────────────────────────────────── */
let selectedCollegeId = null;

function selectCollege(collegeId, collegeName) {
    selectedCollegeId = collegeId;

    document.getElementById('collegeLabel').textContent = collegeName;
    document.getElementById('collegeLabel').style.color = '#1f2937';
    document.getElementById('selectedCollegeName').textContent = collegeName;

    document.querySelectorAll('.college-option').forEach(el => {
        el.classList.toggle('active', el.dataset.id == collegeId);
    });

    document.getElementById('collegeSelectWrapper').classList.remove('open');
    document.getElementById('collegeChevron').style.transform = '';

    // Show loading, hide panel
    document.getElementById('collegeStudentsPanel').style.display = 'none';
    document.getElementById('collegeStudentLoading').style.display = 'block';

    fetch(`/adminarea/campaigns/college-students/${collegeId}`, {
        headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' }
    })
    .then(r => r.json())
    .then(data => {
        document.getElementById('collegeStudentLoading').style.display = 'none';

        // ✅ Parse HTML response se students nikalo aur panel mein render karo
        const tempDiv = document.createElement('div');
        tempDiv.innerHTML = data.message;

        const items = tempDiv.querySelectorAll('.user-item');
        const collegeStudentList = document.getElementById('collegeStudentList');

        // Already selected user IDs (main list se)
        const alreadySelectedIds = new Set(
            [...document.querySelectorAll('#userList input[type="checkbox"]:checked')]
                .map(cb => parseInt(cb.value))
        );

        if (items.length === 0) {
            collegeStudentList.innerHTML = `<div style="padding:.875rem;text-align:center;color:#9ca3af;font-size:.75rem;font-style:italic;">No students found in this college.</div>`;
            document.getElementById('collegeStudentCount').textContent = '0 students';
        } else {
            collegeStudentList.innerHTML = '';
            items.forEach(item => {
                const cb = item.querySelector('input[type="checkbox"]');
                if (!cb) return;

                const userId   = parseInt(cb.value);
                const userName  = item.querySelector('.user-item-name')?.textContent?.trim() || '';
                const userEmail = item.querySelector('.user-item-email')?.textContent?.trim() || '';
                const isAlready = alreadySelectedIds.has(userId);

                const label = document.createElement('label');
                label.className = `user-item college-student-item ${isAlready ? 'already-selected' : ''}`;
                label.dataset.name  = userName.toLowerCase();
                label.dataset.email = userEmail.toLowerCase();
                if (isAlready) label.style.pointerEvents = 'none';

                label.innerHTML = `
                    <input type="checkbox"
                           class="college-student-cb"
                           data-user-id="${userId}"
                           data-user-name="${escAttr(userName)}"
                           data-user-email="${escAttr(userEmail)}"
                           ${isAlready ? 'disabled checked' : ''}
                           style="accent-color:var(--primary-cyan);width:14px;height:14px;flex-shrink:0;">
                    <div style="flex:1;min-width:0;">
                        <div class="user-item-name">${escHtml(userName)}</div>
                        <div class="user-item-email">${escHtml(userEmail)}</div>
                    </div>
                    ${isAlready ? '<span class="already-tag">Already added</span>' : ''}
                `;

                // Change listener — sync to main user list
                const newCb = label.querySelector('.college-student-cb');
                if (!isAlready) {
                    newCb.addEventListener('change', function() {
                        syncStudentToMainList(userId, userName, userEmail, this.checked);
                        label.classList.toggle('selected', this.checked);
                    });
                }

                collegeStudentList.appendChild(label);
            });

            document.getElementById('collegeStudentCount').textContent = items.length + ' students';
        }

        // ✅ Panel dikhao — college dropdown ke neeche
        document.getElementById('collegeStudentsPanel').style.display = 'block';
    })
    .catch(() => {
        document.getElementById('collegeStudentLoading').style.display = 'none';
        alert('Failed to load students. Please try again.');
    });
}

/* ─────────────────────────────────────────
   Render college students in panel
───────────────────────────────────────── */
function renderCollegeStudents(students, collegeName) {
    const list = document.getElementById('collegeStudentList');

    // Get already-selected user IDs from main user list
    const alreadySelectedIds = new Set(
        [...document.querySelectorAll('#userList input[type="checkbox"]:checked')]
            .map(cb => parseInt(cb.value))
    );

    if (students.length === 0) {
        list.innerHTML = `<div style="padding:.875rem;text-align:center;color:#9ca3af;font-size:.75rem;font-style:italic;">No students found in this college.</div>`;
        document.getElementById('collegeStudentsPanel').style.display = 'block';
        document.getElementById('collegeStudentCount').textContent = '0 students';
        return;
    }

    list.innerHTML = students.map(student => {
        const isAlready = alreadySelectedIds.has(student.id);
        return `
        <label class="user-item college-student-item ${isAlready ? 'already-selected' : ''}"
               data-name="${(student.full_name || '').toLowerCase()}"
               data-email="${(student.user.email || '').toLowerCase()}"
               data-id="${student.id}"
               style="${isAlready ? 'pointer-events:none;' : ''}">
            <input type="checkbox"
                   class="college-student-cb"
                   data-user-id="${student.id}"
                   data-user-name="${escAttr(student.full_name)}"
                   data-user-email="${escAttr(student.user.email)}"
                   ${isAlready ? 'disabled checked' : ''}
                   style="accent-color:var(--primary-cyan);width:14px;height:14px;flex-shrink:0;">
            <div style="flex:1;min-width:0;">
                <div class="user-item-name">${escHtml(student.full_name)}</div>
                <div class="user-item-email">${escHtml(student.user.email)}</div>
            </div>
            ${isAlready ? '<span class="already-tag">Already added</span>' : ''}
        </label>`;
    }).join('');

    document.getElementById('collegeStudentCount').textContent = students.length + ' students';
    document.getElementById('collegeStudentsPanel').style.display = 'block';

    // Attach change listeners — add/remove from main user list
    document.querySelectorAll('.college-student-cb:not([disabled])').forEach(cb => {
        cb.addEventListener('change', function() {
            syncStudentToMainList(
                parseInt(this.dataset.userId),
                this.dataset.userName,
                this.dataset.userEmail,
                this.checked
            );
            this.closest('.user-item').classList.toggle('selected', this.checked);
        });
    });
}

/* ─────────────────────────────────────────
   Sync college student → main user list
   (Add checkbox to #userList dynamically)
───────────────────────────────────────── */
function syncStudentToMainList(userId, userName, userEmail, add) {
    const userList = document.getElementById('userList');
    const existing = userList.querySelector(`input[value="${userId}"]`);

    if (add) {
        if (existing) {
            existing.checked = true;
            existing.closest('.user-item').classList.add('selected');
        } else {
            // Create new item in main list
            const label = document.createElement('label');
            label.className = 'user-item selected college-injected';
            label.dataset.name  = (userName  || '').toLowerCase();
            label.dataset.email = (userEmail || '').toLowerCase();
            label.innerHTML = `
                <input type="checkbox" name="user_ids[]" value="${userId}" checked
                       style="accent-color:var(--primary-cyan);width:14px;height:14px;">
                <div style="flex:1;min-width:0;">
                    <div class="user-item-name">${escHtml(userName)}</div>
                    <div class="user-item-email">${escHtml(userEmail)}</div>
                </div>
                <span style="font-size:.62rem;background:#dbeafe;color:#1e40af;padding:1px 6px;border-radius:999px;font-weight:600;">College</span>`;
            label.querySelector('input').addEventListener('change', function() {
                this.closest('.user-item').classList.toggle('selected', this.checked);
                updateCount();
                // Also uncheck in college panel
                const collegeCb = document.querySelector(`.college-student-cb[data-user-id="${userId}"]`);
                if (collegeCb) { collegeCb.checked = false; collegeCb.closest('.user-item').classList.remove('selected'); }
            });
            userList.appendChild(label);
        }
    } else {
        // Remove or uncheck from main list
        if (existing) {
            existing.checked = false;
            existing.closest('.user-item').classList.remove('selected');
            // If it was college-injected, remove entirely
            if (existing.closest('.college-injected')) {
                existing.closest('.user-item').remove();
            }
        }
    }
    updateCount();
}

/* ─────────────────────────────────────────
   College student search filter
───────────────────────────────────────── */
function filterCollegeStudents(q) {
    const term = q.toLowerCase().trim();
    document.querySelectorAll('#collegeStudentList .college-student-item').forEach(item => {
        item.style.display =
            (item.dataset.name.includes(term) || item.dataset.email.includes(term))
            ? 'flex' : 'none';
    });
}

/* Select / Deselect All college students */
function selectAllCollegeStudents() {
    document.querySelectorAll('.college-student-cb:not([disabled]):not(:checked)').forEach(cb => {
        cb.checked = true;
        cb.dispatchEvent(new Event('change'));
    });
}
function deselectAllCollegeStudents() {
    document.querySelectorAll('.college-student-cb:not([disabled]):checked').forEach(cb => {
        cb.checked = false;
        cb.dispatchEvent(new Event('change'));
    });
}

/* ─────────────────────────────────────────
   Dynamic Variable Copy
───────────────────────────────────────── */
function copyVar(btn) {
    const varText = btn.dataset.var;
    navigator.clipboard.writeText(varText).then(() => {
        btn.classList.add('copied');
        const toast = document.getElementById('copiedToast');
        toast.textContent = `✓ Copied: ${varText}`;
        toast.style.display = 'block';
        setTimeout(() => {
            btn.classList.remove('copied');
            toast.style.display = 'none';
        }, 2000);
    }).catch(() => {
        // Fallback
        const ta = document.createElement('textarea');
        ta.value = varText; ta.style.position = 'fixed'; ta.style.opacity = '0';
        document.body.appendChild(ta); ta.select();
        document.execCommand('copy'); document.body.removeChild(ta);
        btn.classList.add('copied');
        setTimeout(() => btn.classList.remove('copied'), 2000);
    });
}

/* ─────────────────────────────────────────
   HTML escape helpers
───────────────────────────────────────── */
function escHtml(s) {
    if (!s) return '';
    return String(s).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
}
function escAttr(s) {
    if (!s) return '';
    return String(s).replace(/"/g, '&quot;').replace(/'/g, '&#39;');
}
</script>
