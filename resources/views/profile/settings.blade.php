@extends(auth()->check() && (auth()->user()->isSuperadmin() || auth()->user()->isGuru()) ? 'layouts.admin' : 'layouts.main')

@section('title', 'Account Settings')

@push('styles')
    <style>
        .settings-container {
            display: grid;
            grid-template-columns: 1fr;
            gap: 24px;
            max-width: 1200px;
            margin: 0 auto;
        }

        @media (min-width: 992px) {
            .settings-container {
                grid-template-columns: 320px 1fr;
                align-items: start;
            }
        }

        /* Left Sidebar Card */
        .profile-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.04);
            border: 1px solid #f1f5f9;
            overflow: hidden;
        }

        .profile-header-bg {
            height: 100px;
            background: linear-gradient(135deg, #2563eb, #6366f1);
            position: relative;
        }

        .profile-content {
            padding: 0 24px 24px;
            text-align: center;
            margin-top: -50px;
            position: relative;
            z-index: 10;
        }

        .profile-avatar {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            border: 4px solid white;
            box-shadow: 0 4px 14px rgba(0, 0, 0, 0.1);
            margin-bottom: 16px;
            object-fit: cover;
            background: white;
            position: relative;
        }

        .profile-name {
            font-size: 20px;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 4px;
        }

        .profile-role {
            display: inline-block;
            padding: 4px 12px;
            background: #eff6ff;
            color: #2563eb;
            font-size: 13px;
            font-weight: 600;
            border-radius: 100px;
            text-transform: capitalize;
            margin-bottom: 8px;
        }

        .profile-email {
            color: #64748b;
            font-size: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
        }

        /* Setting Tabs (Left Side) */
        .settings-nav {
            display: flex;
            flex-direction: column;
            padding: 16px;
        }

        .settings-nav-item {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 12px 16px;
            color: #475569;
            font-weight: 600;
            font-size: 15px;
            border-radius: 12px;
            transition: all 0.2s ease;
            cursor: pointer;
            text-decoration: none;
        }

        .settings-nav-item:hover {
            background: #f8fafc;
            color: #1e293b;
        }

        .settings-nav-item.active {
            background: #eff6ff;
            color: #2563eb;
        }

        .settings-nav-item i {
            font-size: 18px;
            width: 24px;
            text-align: center;
        }

        /* Main Settings Content Area */
        .settings-main {
            background: white;
            border-radius: 20px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.04);
            border: 1px solid #f1f5f9;
            overflow: hidden;
        }

        .settings-section-header {
            padding: 24px 32px;
            border-bottom: 1px solid #f1f5f9;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .settings-section-title {
            font-size: 20px;
            font-weight: 700;
            color: #0f172a;
            margin: 0;
        }

        .settings-section-desc {
            font-size: 14px;
            color: #64748b;
            margin-top: 4px;
        }

        .settings-form {
            padding: 32px;
        }

        /* Form Enhanced Styling */
        .form-group {
            margin-bottom: 24px;
        }

        .form-group label {
            font-size: 14px;
            font-weight: 600;
            color: #334155;
            margin-bottom: 8px;
            display: block;
        }

        .form-control-modern {
            width: 100%;
            padding: 14px 16px;
            border: 1px solid #cbd5e1;
            border-radius: 12px;
            font-size: 15px;
            color: #1e293b;
            transition: all 0.2s;
            background: #f8fafc;
        }

        .form-control-modern:focus {
            outline: none;
            border-color: #3b82f6;
            background: #ffffff;
            box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.1);
        }

        .form-control-modern:disabled {
            background: #f1f5f9;
            cursor: not-allowed;
            color: #94a3b8;
        }

        /* Custom Save Button */
        .btn-save-settings {
            background: #2563eb;
            color: white;
            border: none;
            padding: 14px 32px;
            border-radius: 12px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.2);
            display: inline-flex;
            align-items: center;
            gap: 10px;
        }

        .btn-save-settings:hover {
            background: #1d4ed8;
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(37, 99, 235, 0.3);
        }

        .section-divider {
            height: 1px;
            background: #f1f5f9;
            margin: 32px 0;
        }

        /* Mobile handling for main layout */
        @media (max-width: 768px) {
            .settings-form {
                padding: 24px 20px;
            }

            .settings-section-header {
                padding: 20px;
            }
        }
    </style>
@endpush

@section('content')
    <div class="content-wrapper" style="padding: 24px;">

        <div class="settings-container">

            <!-- Sidebar Navigation & Profile Card -->
            <div class="settings-sidebar">
                <div class="profile-card">
                    <div class="profile-header-bg"></div>
                    <div class="profile-content">
                        <img src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name) }}&background=2563eb&color=fff&size=200"
                            alt="Avatar" class="profile-avatar">
                        <h3 class="profile-name">{{ auth()->user()->name }}</h3>
                        <div class="profile-role">
                            {{ auth()->user()->role ?? 'Student' }}
                        </div>
                        <div class="profile-email">
                            <i class="far fa-envelope"></i>
                            {{ auth()->user()->email }}
                        </div>
                    </div>

                    <div class="settings-nav">
                        <div class="settings-nav-item active" id="nav-account" onclick="switchSettingsTab('account')">
                            <i class="fas fa-user-circle"></i>
                            Account Details
                        </div>
                        <div class="settings-nav-item" id="nav-security" onclick="switchSettingsTab('security')">
                            <i class="fas fa-lock"></i>
                            Security & Password
                        </div>
                        <div class="settings-nav-item" id="nav-notifications" onclick="switchSettingsTab('notifications')">
                            <i class="fas fa-bell"></i>
                            Notifications
                        </div>
                        <!-- Form Logout inside nav -->
                        <form method="POST" action="{{ route('logout') }}" style="margin-top: 16px;">
                            @csrf
                            <button type="submit" class="settings-nav-item w-100"
                                style="background: none; border: none; color: #ef4444; justify-content: flex-start;">
                                <i class="fas fa-sign-out-alt"></i>
                                Logout Account
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Main Settings Area -->
            <div class="settings-main">
                <div class="settings-section-header">
                    <div>
                        <h2 class="settings-section-title">Account Settings</h2>
                        <p class="settings-section-desc">Manage your personal information and preferences.</p>
                    </div>
                </div>

                <form action="#" method="POST" class="settings-form">
                    @csrf

                    <!-- ACCOUNT DETAILS SECTION -->
                    <div id="section-account" class="settings-section">
                        <h4 style="font-size: 16px; font-weight: 700; color: #1e293b; margin-bottom: 20px;">
                            <i class="fas fa-id-card text-primary me-2"></i> Personal Information
                        </h4>

                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label>Full Name</label>
                                    <input type="text" class="form-control-modern" value="{{ auth()->user()->name }}">
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label>Email Address</label>
                                    <input type="email" class="form-control-modern" value="{{ auth()->user()->email }}"
                                        disabled>
                                    <small class="text-muted mt-2 d-block"><i class="fas fa-info-circle me-1"></i> Contact
                                        administrator to change your email address.</small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- SECURITY SECTION -->
                    <div id="section-security" class="settings-section" style="display: none;">
                        <h4 style="font-size: 16px; font-weight: 700; color: #1e293b; margin-bottom: 20px;">
                            <i class="fas fa-shield-alt text-success me-2"></i> Update Password
                        </h4>
                        <p class="text-muted mb-4" style="font-size: 14px;">Leave the fields below empty if you don't wish
                            to
                            change your password.</p>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Current Password</label>
                                    <input type="password" name="current_password" class="form-control-modern"
                                        placeholder="Enter current password">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>New Password</label>
                                    <input type="password" name="new_password" class="form-control-modern"
                                        placeholder="Create a new password">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- NOTIFICATIONS SECTION -->
                    <div id="section-notifications" class="settings-section" style="display: none;">
                        <h4 style="font-size: 16px; font-weight: 700; color: #1e293b; margin-bottom: 20px;">
                            <i class="fas fa-bell text-warning me-2"></i> Communication Preferences
                        </h4>
                        <p class="text-muted mb-4" style="font-size: 14px;">Manage how we contact you and what alerts you
                            receive.</p>

                        <div class="form-check form-switch mb-3">
                            <input class="form-check-input" type="checkbox" id="notif-email" checked>
                            <label class="form-check-label fw-bold d-block" for="notif-email">Email Notifications</label>
                            <small class="text-muted">Receive updates about your account via email.</small>
                        </div>

                        <div class="form-check form-switch mb-3">
                            <input class="form-check-input" type="checkbox" id="notif-course" checked>
                            <label class="form-check-label fw-bold d-block" for="notif-course">Course Announcements</label>
                            <small class="text-muted">Be notified when new modules or tryouts are assigned to you.</small>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end mt-4 pt-4 border-top">
                        <button type="button" class="btn btn-light px-4 py-2 fw-bold text-muted me-3"
                            style="border-radius: 12px; border: 1px solid #e2e8f0;">Cancel</button>
                        <button type="submit" class="btn-save-settings">
                            <i class="fas fa-check-circle"></i>
                            Save Changes
                        </button>
                    </div>
                </form>
            </div>

        </div>
    </div>
@endsection

@push('scripts')
    <script>
        function switchSettingsTab(tabId) {
            // Remove active class from all nav items
            document.querySelectorAll('.settings-nav-item').forEach(item => {
                if (item.id && item.id.startsWith('nav-')) {
                    item.classList.remove('active');
                }
            });

            // Hide all sections
            document.querySelectorAll('.settings-section').forEach(section => {
                section.style.display = 'none';
            });

            // Add active class to clicked nav item
            const navItem = document.getElementById('nav-' + tabId);
            if (navItem) navItem.classList.add('active');

            // Show target section
            const targetSection = document.getElementById('section-' + tabId);
            if (targetSection) targetSection.style.display = 'block';

            // Update header texts based on tab selection
            const titleEl = document.querySelector('.settings-section-title');
            const descEl = document.querySelector('.settings-section-desc');

            if (tabId === 'account') {
                titleEl.textContent = 'Account Settings';
                descEl.textContent = 'Manage your personal information and preferences.';
            } else if (tabId === 'security') {
                titleEl.textContent = 'Security & Password';
                descEl.textContent = 'Keep your account secure with a strong password.';
            } else if (tabId === 'notifications') {
                titleEl.textContent = 'Notifications';
                descEl.textContent = 'Control the messages and alerts you receive.';
            }
        }
    </script>
@endpush