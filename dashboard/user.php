<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard | Blog App</title>
    <style>
        :root {
            --primary: #4361ee;
            --secondary: #3a0ca3;
            --success: #4cc9f0;
            --light: #f8f9fa;
            --dark: #212529;
            --gray: #6c757d;
            --danger: #e63946;
            --warning: #fca311;
            --border-radius: 8px;
            --box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            --transition: all 0.3s ease;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background-color: #f5f7fb;
            color: var(--dark);
            line-height: 1.6;
        }

        .container {
            display: flex;
            min-height: 100vh;
        }

        /* Sidebar Styles */
        .sidebar {
            width: 250px;
            background: var(--primary);
            color: white;
            padding: 20px;
            transition: var(--transition);
            box-shadow: var(--box-shadow);
        }

        .sidebar-header {
            display: flex;
            align-items: center;
            margin-bottom: 30px;
        }

        .sidebar-header h2 {
            margin-left: 10px;
            font-size: 1.5rem;
        }

        .sidebar-menu {
            list-style: none;
        }

        .sidebar-menu li {
            margin-bottom: 10px;
        }

        .sidebar-menu a {
            display: block;
            color: white;
            text-decoration: none;
            padding: 12px 15px;
            border-radius: var(--border-radius);
            transition: var(--transition);
        }

        .sidebar-menu a:hover, .sidebar-menu a.active {
            background: var(--secondary);
        }

        .sidebar-menu i {
            margin-right: 10px;
            width: 20px;
            text-align: center;
        }

        /* Main Content Styles */
        .main-content {
            flex: 1;
            padding: 20px;
            overflow-y: auto;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            padding-bottom: 15px;
            border-bottom: 1px solid #e0e0e0;
        }

        .user-info {
            display: flex;
            align-items: center;
        }

        .user-avatar {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: var(--secondary);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            font-size: 1.2rem;
            margin-right: 15px;
        }

        .dashboard-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .card {
            background: white;
            border-radius: var(--border-radius);
            padding: 20px;
            box-shadow: var(--box-shadow);
        }

        .stat-card {
            display: flex;
            align-items: center;
        }

        .stat-icon {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 15px;
            font-size: 1.5rem;
        }

        .bg-primary {
            background: rgba(67, 97, 238, 0.2);
            color: var(--primary);
        }

        .bg-success {
            background: rgba(76, 201, 240, 0.2);
            color: var(--success);
        }

        .bg-warning {
            background: rgba(252, 163, 17, 0.2);
            color: var(--warning);
        }

        .bg-danger {
            background: rgba(230, 57, 70, 0.2);
            color: var(--danger);
        }

        .stat-info h3 {
            font-size: 1.8rem;
            margin-bottom: 5px;
        }

        .stat-info p {
            color: var(--gray);
            font-size: 0.9rem;
        }

        .section-title {
            margin-bottom: 20px;
            font-size: 1.5rem;
            color: var(--dark);
        }

        /* Table Styles */
        .recent-posts {
            margin-bottom: 30px;
        }

        .post-table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: var(--border-radius);
            overflow: hidden;
            box-shadow: var(--box-shadow);
        }

        .post-table th, .post-table td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid #e0e0e0;
        }

        .post-table th {
            background: var(--light);
            font-weight: 600;
        }

        .post-table tr:last-child td {
            border-bottom: none;
        }

        .status {
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 500;
        }

        .published {
            background: rgba(76, 201, 240, 0.2);
            color: var(--success);
        }

        .draft {
            background: rgba(252, 163, 17, 0.2);
            color: var(--warning);
        }

        .action-btn {
            padding: 5px 10px;
            border: none;
            border-radius: var(--border-radius);
            cursor: pointer;
            margin-right: 5px;
            transition: var(--transition);
        }

        .edit-btn {
            background: var(--success);
            color: white;
        }

        .delete-btn {
            background: var(--danger);
            color: white;
        }

        /* Form Styles */
        .profile-form {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
        }

        .form-control {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #e0e0e0;
            border-radius: var(--border-radius);
            transition: var(--transition);
        }

        .form-control:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(67, 97, 238, 0.2);
        }

        .btn {
            padding: 12px 20px;
            border: none;
            border-radius: var(--border-radius);
            cursor: pointer;
            font-weight: 500;
            transition: var(--transition);
        }

        .btn-primary {
            background: var(--primary);
            color: white;
        }

        .btn-primary:hover {
            background: var(--secondary);
        }

        /* Tabs */
        .tabs {
            display: flex;
            margin-bottom: 20px;
            border-bottom: 1px solid #e0e0e0;
        }

        .tab {
            padding: 10px 20px;
            cursor: pointer;
            transition: var(--transition);
        }

        .tab.active {
            border-bottom: 3px solid var(--primary);
            color: var(--primary);
            font-weight: 500;
        }

        .tab-content {
            display: none;
        }

        .tab-content.active {
            display: block;
        }

        /* Responsive Styles */
        @media (max-width: 992px) {
            .container {
                flex-direction: column;
            }
            .sidebar {
                width: 100%;
                padding: 10px;
            }
            .sidebar-header {
                margin-bottom: 15px;
            }
            .profile-form {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 576px) {
            .dashboard-cards {
                grid-template-columns: 1fr;
            }
            .header {
                flex-direction: column;
                align-items: flex-start;
            }
            .user-info {
                margin-bottom: 15px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Sidebar -->
        <div class="sidebar">
            <div class="sidebar-header">
                <h2>Blog Dashboard</h2>
            </div>
            <ul class="sidebar-menu">
                <li><a href="#" class="active" data-tab="dashboard"><i>📊</i> Dashboard</a></li>
                <li><a href="#" data-tab="profile"><i>👤</i> Profile</a></li>
                <li><a href="#" data-tab="posts"><i>📝</i> My Posts</a></li>
                <li><a href="#" data-tab="new-post"><i>➕</i> New Post</a></li>
                <li><a href="#" data-tab="settings"><i>⚙️</i> Settings</a></li>
                <li><a href="#"><i>🚪</i> Logout</a></li>
            </ul>
        </div>

        <!-- Main Content -->
        <div class="main-content">
            <div class="header">
                <div class="user-info">
                    <div class="user-avatar">JS</div>
                    <div>
                        <h3>John Smith</h3>
                        <p>Administrator</p>
                    </div>
                </div>
                <div class="header-actions">
                    <button class="btn btn-primary">Create New Post</button>
                </div>
            </div>

            <!-- Dashboard Tab -->
            <div class="tab-content active" id="dashboard">
                <div class="dashboard-cards">
                    <div class="card stat-card">
                        <div class="stat-icon bg-primary">
                            <i>📝</i>
                        </div>
                        <div class="stat-info">
                            <h3>24</h3>
                            <p>Total Posts</p>
                        </div>
                    </div>
                    <div class="card stat-card">
                        <div class="stat-icon bg-success">
                            <i>👁️</i>
                        </div>
                        <div class="stat-info">
                            <h3>12,845</h3>
                            <p>Total Views</p>
                        </div>
                    </div>
                    <div class="card stat-card">
                        <div class="stat-icon bg-warning">
                            <i>💬</i>
                        </div>
                        <div class="stat-info">
                            <h3>348</h3>
                            <p>Total Comments</p>
                        </div>
                    </div>
                    <div class="card stat-card">
                        <div class="stat-icon bg-danger">
                            <i>❤️</i>
                        </div>
                        <div class="stat-info">
                            <h3>2,451</h3>
                            <p>Total Likes</p>
                        </div>
                    </div>
                </div>

                <div class="recent-posts">
                    <h2 class="section-title">Recent Posts</h2>
                    <table class="post-table">
                        <thead>
                            <tr>
                                <th>Title</th>
                                <th>Date</th>
                                <th>Views</th>
                                <th>Comments</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>Introduction to Web Development</td>
                                <td>Jun 12, 2023</td>
                                <td>1,245</td>
                                <td>42</td>
                                <td><span class="status published">Published</span></td>
                                <td>
                                    <button class="action-btn edit-btn">Edit</button>
                                    <button class="action-btn delete-btn">Delete</button>
                                </td>
                            </tr>
                            <tr>
                                <td>Advanced CSS Techniques</td>
                                <td>May 28, 2023</td>
                                <td>3,587</td>
                                <td>87</td>
                                <td><span class="status published">Published</span></td>
                                <td>
                                    <button class="action-btn edit-btn">Edit</button>
                                    <button class="action-btn delete-btn">Delete</button>
                                </td>
                            </tr>
                            <tr>
                                <td>JavaScript Best Practices</td>
                                <td>May 15, 2023</td>
                                <td>2,134</td>
                                <td>56</td>
                                <td><span class="status published">Published</span></td>
                                <td>
                                    <button class="action-btn edit-btn">Edit</button>
                                    <button class="action-btn delete-btn">Delete</button>
                                </td>
                            </tr>
                            <tr>
                                <td>Upcoming Trends in UI Design</td>
                                <td>May 5, 2023</td>
                                <td>984</td>
                                <td>23</td>
                                <td><span class="status draft">Draft</span></td>
                                <td>
                                    <button class="action-btn edit-btn">Edit</button>
                                    <button class="action-btn delete-btn">Delete</button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Profile Tab -->
            <div class="tab-content" id="profile">
                <h2 class="section-title">Profile Settings</h2>
                <div class="card">
                    <form class="profile-form">
                        <div class="form-group">
                            <label for="name">Full Name</label>
                            <input type="text" id="name" class="form-control" value="John Smith">
                        </div>
                        <div class="form-group">
                            <label for="email">Email Address</label>
                            <input type="email" id="email" class="form-control" value="john.smith@example.com">
                        </div>
                        <div class="form-group">
                            <label for="username">Username</label>
                            <input type="text" id="username" class="form-control" value="johnsmith">
                        </div>
                        <div class="form-group">
                            <label for="bio">Bio</label>
                            <textarea id="bio" class="form-control" rows="4">Frontend developer and UX enthusiast. Love to write about web technologies and design principles.</textarea>
                        </div>
                        <div class="form-group">
                            <label for="website">Website</label>
                            <input type="url" id="website" class="form-control" value="https://johnsmith.dev">
                        </div>
                        <div class="form-group">
                            <label for="location">Location</label>
                            <input type="text" id="location" class="form-control" value="San Francisco, CA">
                        </div>
                        <div class="form-group">
                            <button type="submit" class="btn btn-primary">Update Profile</button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Posts Tab -->
            <div class="tab-content" id="posts">
                <h2 class="section-title">My Blog Posts</h2>
                <div class="card">
                    <table class="post-table">
                        <thead>
                            <tr>
                                <th>Title</th>
                                <th>Date</th>
                                <th>Views</th>
                                <th>Comments</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>Introduction to Web Development</td>
                                <td>Jun 12, 2023</td>
                                <td>1,245</td>
                                <td>42</td>
                                <td><span class="status published">Published</span></td>
                                <td>
                                    <button class="action-btn edit-btn">Edit</button>
                                    <button class="action-btn delete-btn">Delete</button>
                                </td>
                            </tr>
                            <tr>
                                <td>Advanced CSS Techniques</td>
                                <td>May 28, 2023</td>
                                <td>3,587</td>
                                <td>87</td>
                                <td><span class="status published">Published</span></td>
                                <td>
                                    <button class="action-btn edit-btn">Edit</button>
                                    <button class="action-btn delete-btn">Delete</button>
                                </td>
                            </tr>
                            <tr>
                                <td>JavaScript Best Practices</td>
                                <td>May 15, 2023</td>
                                <td>2,134</td>
                                <td>56</td>
                                <td><span class="status published">Published</span></td>
                                <td>
                                    <button class="action-btn edit-btn">Edit</button>
                                    <button class="action-btn delete-btn">Delete</button>
                                </td>
                            </tr>
                            <tr>
                                <td>Upcoming Trends in UI Design</td>
                                <td>May 5, 2023</td>
                                <td>984</td>
                                <td>23</td>
                                <td><span class="status draft">Draft</span></td>
                                <td>
                                    <button class="action-btn edit-btn">Edit</button>
                                    <button class="action-btn delete-btn">Delete</button>
                                </td>
                            </tr>
                            <tr>
                                <td>Getting Started with React</td>
                                <td>Apr 22, 2023</td>
                                <td>4,321</td>
                                <td>132</td>
                                <td><span class="status published">Published</span></td>
                                <td>
                                    <button class="action-btn edit-btn">Edit</button>
                                    <button class="action-btn delete-btn">Delete</button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- New Post Tab -->
            <div class="tab-content" id="new-post">
                <h2 class="section-title">Create New Post</h2>
                <div class="card">
                    <form>
                        <div class="form-group">
                            <label for="post-title">Post Title</label>
                            <input type="text" id="post-title" class="form-control" placeholder="Enter post title">
                        </div>
                        <div class="form-group">
                            <label for="post-content">Content</label>
                            <textarea id="post-content" class="form-control" rows="10" placeholder="Write your content here..."></textarea>
                        </div>
                        <div class="form-group">
                            <label for="post-tags">Tags</label>
                            <input type="text" id="post-tags" class="form-control" placeholder="Add tags (comma separated)">
                        </div>
                        <div class="form-group">
                            <label for="post-category">Category</label>
                            <select id="post-category" class="form-control">
                                <option value="">Select a category</option>
                                <option value="technology">Technology</option>
                                <option value="design">Design</option>
                                <option value="development">Development</option>
                                <option value="business">Business</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="post-image">Featured Image</label>
                            <input type="file" id="post-image" class="form-control">
                        </div>
                        <div class="form-group">
                            <button type="submit" class="btn btn-primary">Publish Post</button>
                            <button type="button" class="btn">Save as Draft</button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Settings Tab -->
            <div class="tab-content" id="settings">
                <h2 class="section-title">Account Settings</h2>
                <div class="tabs">
                    <div class="tab active" data-subtab="account">Account</div>
                    <div class="tab" data-subtab="security">Security</div>
                    <div class="tab" data-subtab="notifications">Notifications</div>
                </div>
                
                <div class="subtab-content active" id="account">
                    <div class="card">
                        <form>
                            <div class="form-group">
                                <label for="language">Language</label>
                                <select id="language" class="form-control">
                                    <option value="en">English</option>
                                    <option value="es">Spanish</option>
                                    <option value="fr">French</option>
                                    <option value="de">German</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="timezone">Timezone</label>
                                <select id="timezone" class="form-control">
                                    <option value="-12">(GMT -12:00) International Date Line West</option>
                                    <option value="-8">(GMT -08:00) Pacific Time (US & Canada)</option>
                                    <option value="-5">(GMT -05:00) Eastern Time (US & Canada)</option>
                                    <option value="0" selected>(GMT) Greenwich Mean Time: Dublin, London</option>
                                    <option value="1">(GMT +01:00) Brussels, Copenhagen, Madrid, Paris</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <div class="form-check">
                                    <input type="checkbox" id="email-notifications" checked>
                                    <label for="email-notifications">Receive email notifications</label>
                                </div>
                            </div>
                            <div class="form-group">
                                <button type="submit" class="btn btn-primary">Save Settings</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Tab switching functionality
        document.querySelectorAll('.sidebar-menu a').forEach(tab => {
            tab.addEventListener('click', function(e) {
                e.preventDefault();
                
                // Remove active class from all tabs
                document.querySelectorAll('.sidebar-menu a').forEach(t => t.classList.remove('active'));
                document.querySelectorAll('.tab-content').forEach(t => t.classList.remove('active'));
                
                // Add active class to clicked tab
                this.classList.add('active');
                
                // Show corresponding content
                const tabId = this.getAttribute('data-tab');
                document.getElementById(tabId).classList.add('active');
            });
        });

        // Subtabs for settings
        document.querySelectorAll('.tab').forEach(tab => {
            tab.addEventListener('click', function() {
                // Remove active class from all tabs
                document.querySelectorAll('.tab').forEach(t => t.classList.remove('active'));
                document.querySelectorAll('.subtab-content').forEach(t => t.classList.remove('active'));
                
                // Add active class to clicked tab
                this.classList.add('active');
                
                // Show corresponding content
                const subtabId = this.getAttribute('data-subtab');
                if (subtabId) {
                    document.getElementById(subtabId).classList.add('active');
                }
            });
        });

        // Sample functionality for demonstration
        document.querySelectorAll('.edit-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                alert('Edit functionality would open here.');
            });
        });

        document.querySelectorAll('.delete-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                if (confirm('Are you sure you want to delete this post?')) {
                    alert('Post would be deleted now.');
                }
            });
        });

        // Form submission handlers
        document.querySelectorAll('form').forEach(form => {
            form.addEventListener('submit', function(e) {
                e.preventDefault();
                alert('Form would be submitted now.');
            });
        });
    </script>
</body>
</html>