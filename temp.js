
      // Sidebar toggle for mobile
      const sidebar = document.getElementById('sidebar');
      const sidebarToggle = document.getElementById('sidebar-toggle');
      const sidebarOverlay = document.getElementById('sidebar-overlay');

      function toggleSidebar() {
        const isClosed = sidebar.classList.contains('-translate-x-full');
        if (isClosed) {
          sidebar.classList.remove('-translate-x-full');
          sidebarOverlay.classList.remove('hidden');
        } else {
          sidebar.classList.add('-translate-x-full');
          sidebarOverlay.classList.add('hidden');
        }
      }

      sidebarToggle.addEventListener('click', toggleSidebar);
      sidebarOverlay.addEventListener('click', toggleSidebar);

      // Navigation handling
      const navItems = document.querySelectorAll('.nav-item');
      const sections = document.querySelectorAll('.content-section');

      function showSection(sectionId) {
        // Update nav items
        navItems.forEach(item => {
          if (item.dataset.section === sectionId) {
            item.classList.add('nav-item-active');
            item.classList.remove('text-neutral-400', 'hover:text-white');
          } else {
            item.classList.remove('nav-item-active');
            item.classList.add('text-neutral-400', 'hover:text-white');
          }
        });

        // Show selected section, hide others
        sections.forEach(section => {
          if (section.id === sectionId) {
            section.classList.remove('hidden');
            // Re-trigger animation
            section.style.opacity = '0';
            section.style.transform = 'translateY(30px)';
            setTimeout(() => {
              section.style.opacity = '1';
              section.style.transform = 'translateY(0)';
            }, 50);
          } else {
            section.classList.add('hidden');
          }
        });

        // Close mobile sidebar after selection
        if (window.innerWidth < 1024) {
          toggleSidebar();
        }
      }

      // Add click listeners to nav items
      navItems.forEach(item => {
        item.addEventListener('click', (e) => {
          e.preventDefault();
          const sectionId = item.dataset.section;
          showSection(sectionId);

          // Update URL hash without scrolling
          history.pushState(null, null, `#${sectionId}`);
        });
      });

      // Handle initial hash or default to overview
      function initializeSection() {
        const hash = window.location.hash.substring(1);
        if (hash && document.getElementById(hash)) {
          showSection(hash);
        } else {
          showSection('overview');
        }
      }

      // Handle browser back/forward
      window.addEventListener('popstate', initializeSection);

      // Initialize on load
      document.addEventListener('DOMContentLoaded', initializeSection);

      // ============================================
      // USERS MANAGEMENT
      // ============================================

      // Sample user data (30 users)
      const users = [
        { id: 1, name: "Admin User", email: "admin@lenscraft.com", role: "admin", status: "active", joined: "2024-01-15", lastActive: "2024-03-30 14:30" },
        { id: 2, name: "John Staff", email: "staff@lenscraft.com", role: "staff", status: "active", joined: "2024-02-01", lastActive: "2024-03-30 09:15" },
        { id: 3, name: "Jane Smith", email: "jane@example.com", role: "user", status: "active", joined: "2024-02-15", lastActive: "2024-03-29 16:45" },
        { id: 4, name: "Mike Johnson", email: "mike@example.com", role: "user", status: "active", joined: "2024-02-20", lastActive: "2024-03-28 11:20" },
        { id: 5, name: "Sarah Wilson", email: "sarah@example.com", role: "user", status: "pending", joined: "2024-03-01", lastActive: "Never" },
        { id: 6, name: "Tom Brown", email: "tom@example.com", role: "staff", status: "inactive", joined: "2024-01-10", lastActive: "2024-03-15 10:00" },
        { id: 7, name: "Emily Davis", email: "emily@example.com", role: "user", status: "active", joined: "2024-03-10", lastActive: "2024-03-30 08:30" },
        { id: 8, name: "Robert Miller", email: "robert@example.com", role: "user", status: "active", joined: "2024-03-12", lastActive: "2024-03-29 14:15" },
        { id: 9, name: "Lisa Anderson", email: "lisa@example.com", role: "user", status: "pending", joined: "2024-03-25", lastActive: "Never" },
        { id: 10, name: "David Taylor", email: "david@example.com", role: "user", status: "inactive", joined: "2024-02-05", lastActive: "2024-03-20 17:45" },
        { id: 11, name: "Maria Garcia", email: "maria@example.com", role: "staff", status: "active", joined: "2024-01-20", lastActive: "2024-03-30 12:00" },
        { id: 12, name: "James Wilson", email: "james@example.com", role: "user", status: "active", joined: "2024-03-05", lastActive: "2024-03-29 09:30" },
        { id: 13, name: "Jennifer White", email: "jennifer@example.com", role: "user", status: "active", joined: "2024-02-28", lastActive: "2024-03-30 07:45" },
        { id: 14, name: "Chris Martin", email: "chris@example.com", role: "user", status: "pending", joined: "2024-03-22", lastActive: "Never" },
        { id: 15, name: "Amanda Lee", email: "amanda@example.com", role: "user", status: "active", joined: "2024-03-08", lastActive: "2024-03-29 22:15" },
        { id: 16, name: "Kevin Chen", email: "kevin@example.com", role: "staff", status: "active", joined: "2024-01-25", lastActive: "2024-03-30 11:30" },
        { id: 17, name: "Stephanie Brown", email: "stephanie@example.com", role: "user", status: "active", joined: "2024-02-10", lastActive: "2024-03-28 15:20" },
        { id: 18, name: "Daniel Kim", email: "daniel@example.com", role: "user", status: "inactive", joined: "2024-01-30", lastActive: "2024-03-10 14:00" },
        { id: 19, name: "Michelle Rodriguez", email: "michelle@example.com", role: "user", status: "active", joined: "2024-03-15", lastActive: "2024-03-30 10:05" },
        { id: 20, name: "Andrew Taylor", email: "andrew@example.com", role: "user", status: "pending", joined: "2024-03-28", lastActive: "Never" },
        { id: 21, name: "Olivia Martinez", email: "olivia@example.com", role: "user", status: "active", joined: "2024-02-22", lastActive: "2024-03-29 18:40" },
        { id: 22, name: "Ryan Thomas", email: "ryan@example.com", role: "staff", status: "active", joined: "2024-01-08", lastActive: "2024-03-30 08:50" },
        { id: 23, name: "Sophia Jackson", email: "sophia@example.com", role: "user", status: "active", joined: "2024-03-03", lastActive: "2024-03-30 13:25" },
        { id: 24, name: "Matthew White", email: "matthew@example.com", role: "user", status: "inactive", joined: "2024-02-14", lastActive: "2024-03-18 16:30" },
        { id: 25, name: "Isabella Harris", email: "isabella@example.com", role: "user", status: "active", joined: "2024-03-12", lastActive: "2024-03-29 20:10" },
        { id: 26, name: "Joshua Clark", email: "joshua@example.com", role: "user", status: "pending", joined: "2024-03-29", lastActive: "Never" },
        { id: 27, name: "Mia Lewis", email: "mia@example.com", role: "user", status: "active", joined: "2024-02-05", lastActive: "2024-03-28 12:15" },
        { id: 28, name: "David Walker", email: "davidw@example.com", role: "staff", status: "active", joined: "2024-01-12", lastActive: "2024-03-30 09:45" },
        { id: 29, name: "Charlotte Hall", email: "charlotte@example.com", role: "user", status: "active", joined: "2024-03-18", lastActive: "2024-03-30 15:20" },
        { id: 30, name: "Joseph Young", email: "joseph@example.com", role: "user", status: "pending", joined: "2024-03-30", lastActive: "Never" }
      ];

      let filteredUsers = [...users];
      let usersCurrentPage = 1;
      const usersPerPage = 5;

      // Render user table
      function renderUsersTable() {
        const tbody = document.getElementById('users-table-body');
        const start = (usersCurrentPage - 1) * usersPerPage;
        const end = start + usersPerPage;
        const pageUsers = filteredUsers.slice(start, end);

        tbody.innerHTML = pageUsers.map(user => `
          <tr class="table-row-hover transition-colors">
            <td class="px-6 py-4">
              <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-neutral-800 rounded-full flex items-center justify-center border border-neutral-700">
                  <span class="text-sm font-medium text-neutral-300">${user.name.charAt(0)}</span>
                </div>
                <div>
                  <p class="text-sm font-medium text-white">${escapeHtml(user.name)}</p>
                  <p class="text-xs text-neutral-500">${escapeHtml(user.email)}</p>
                </div>
              </div>
            </td>
            <td class="px-6 py-4">
              <span class="badge ${getRoleBadgeClass(user.role)}">${capitalizeFirst(user.role)}</span>
            </td>
            <td class="px-6 py-4">
              <span class="badge ${getStatusBadgeClass(user.status)}">${capitalizeFirst(user.status)}</span>
            </td>
            <td class="px-6 py-4 text-sm text-neutral-400">${formatDate(user.joined)}</td>
            <td class="px-6 py-4 text-sm text-neutral-400">${user.lastActive === 'Never' ? 'Never' : formatDateTime(user.lastActive)}</td>
            <td class="px-6 py-4 text-right">
              <div class="flex items-center justify-end gap-2">
                <button onclick="editUser(${user.id})" class="p-2 text-neutral-400 hover:text-white hover:bg-neutral-800 rounded transition-colors" title="Edit">
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                  </svg>
                </button>
                <button onclick="deleteUser(${user.id})" class="p-2 text-neutral-400 hover:text-red-400 hover:bg-neutral-800 rounded transition-colors" title="Delete">
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                  </svg>
                </button>
              </div>
            </td>
          </tr>
        `).join('');

        // Update pagination info
        document.getElementById('users-shown').textContent = pageUsers.length;
        document.getElementById('users-total').textContent = filteredUsers.length;

        renderUsersPagination();
      }

      // Get role badge class
      function getRoleBadgeClass(role) {
        switch(role) {
          case 'admin': return 'badge-danger';
          case 'staff': return 'badge-info';
          case 'user': return 'badge-success';
          default: return 'badge-info';
        }
      }

      // Get status badge class
      function getStatusBadgeClass(status) {
        switch(status) {
          case 'active': return 'badge-success';
          case 'inactive': return 'badge-danger';
          case 'pending': return 'badge-warning';
          default: return 'badge-info';
        }
      }

      // Format date
      function formatDate(dateStr) {
        const date = new Date(dateStr);
        return date.toLocaleDateString('en-US', { year: 'numeric', month: 'short', day: 'numeric' });
      }

      // Format date time
      function formatDateTime(dateStr) {
        const date = new Date(dateStr);
        return date.toLocaleDateString('en-US', { month: 'short', day: 'numeric', hour: '2-digit', minute: '2-digit' });
      }

      // Capitalize first letter
      function capitalizeFirst(str) {
        return str.charAt(0).toUpperCase() + str.slice(1);
      }

      // Escape HTML to prevent XSS
      function escapeHtml(text) {
        if (!text) return '';
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
      }

      // Render pagination
      function renderUsersPagination() {
        const totalPages = Math.ceil(filteredUsers.length / usersPerPage);
        const container = document.getElementById('users-page-numbers');
        const prevBtn = document.getElementById('users-prev');
        const nextBtn = document.getElementById('users-next');

        container.innerHTML = '';

        // Simple pagination (show all page numbers for now)
        for (let i = 1; i <= totalPages; i++) {
          const btn = document.createElement('button');
          btn.className = `px-3 py-2 text-sm font-medium border rounded-lg transition-colors ${i === usersCurrentPage ? 'bg-white text-black border-neutral-700' : 'bg-neutral-800 border-neutral-700 text-neutral-300 hover:bg-neutral-700'}`;
          btn.textContent = i;
          btn.addEventListener('click', () => goToUsersPage(i));
          container.appendChild(btn);
        }

        prevBtn.disabled = usersCurrentPage === 1;
        nextBtn.disabled = usersCurrentPage === totalPages || totalPages === 0;
      }

      // Go to users page
      function goToUsersPage(page) {
        const totalPages = Math.ceil(filteredUsers.length / usersPerPage);
        if (page < 1 || page > totalPages) return;
        usersCurrentPage = page;
        renderUsersTable();
      }

      // Filter users
      function filterUsers() {
        const searchTerm = document.getElementById('user-search').value.toLowerCase();
        const roleFilter = document.getElementById('role-filter').value;
        const statusFilter = document.getElementById('status-filter').value;

        filteredUsers = users.filter(user => {
          const matchesSearch = user.name.toLowerCase().includes(searchTerm) || user.email.toLowerCase().includes(searchTerm);
          const matchesRole = roleFilter === '' || user.role === roleFilter;
          const matchesStatus = statusFilter === '' || user.status === statusFilter;
          return matchesSearch && matchesRole && matchesStatus;
        });

        usersCurrentPage = 1;
        renderUsersTable();
      }

      // Event listeners for filters
      document.getElementById('user-search').addEventListener('input', filterUsers);
      document.getElementById('role-filter').addEventListener('change', filterUsers);
      document.getElementById('status-filter').addEventListener('change', filterUsers);

      document.getElementById('users-prev').addEventListener('click', () => goToUsersPage(usersCurrentPage - 1));
      document.getElementById('users-next').addEventListener('click', () => goToUsersPage(usersCurrentPage + 1));

      // User modal (placeholder)
      function openUserModal(userId = null) {
        if (userId) {
          alert('Edit user functionality would open here (not implemented in demo)');
        } else {
          alert('Add user functionality would open here (not implemented in demo)');
        }
      }

      function editUser(userId) {
        openUserModal(userId);
      }

      function deleteUser(userId) {
        if (confirm('Are you sure you want to delete this user?')) {
          alert(`User ${userId} would be deleted (not implemented in demo)`);
        }
      }

      // Initialize users table when users section becomes visible
      const originalShowSection = showSection;
      showSection = function(sectionId) {
        originalShowSection(sectionId);
        if (sectionId === 'users') {
          renderUsersTable();
        }
      };

      // ============================================
      // CATEGORIES MANAGEMENT
      // ============================================

      // Sample categories data
      const categories = [
        { id: 1, name: "Mirrorless Cameras", description: "Full-frame and APS-C mirrorless camera bodies", icon: "camera", color: "blue", itemCount: 42, status: "active" },
        { id: 2, name: "DSLR Cameras", description: "Traditional digital SLR cameras", icon: "camera", color: "green", itemCount: 18, status: "active" },
        { id: 3, name: "Lenses", description: "Prime and zoom lenses for various mounts", icon: "lens", color: "purple", itemCount: 156, status: "active" },
        { id: 4, name: "Video Equipment", description: "Video cameras, lights, and accessories", icon: "video", color: "yellow", itemCount: 67, status: "active" },
        { id: 5, name: "Audio Gear", description: "Microphones, recorders, and audio accessories", icon: "audio", color: "red", itemCount: 34, status: "active" },
        { id: 6, name: "Tripods & Support", description: "Tripods, monopods, and stabilizers", icon: "tripod", color: "indigo", itemCount: 89, status: "active" },
        { id: 7, name: "Lighting", description: "Studio and on-location lighting equipment", icon: "light", color: "orange", itemCount: 45, status: "inactive" },
        { id: 8, name: "Accessories", description: "Batteries, grips, remotes, and more", icon: "accessory", color: "teal", itemCount: 203, status: "active" }
      ];

      // Icon SVGs
      const categoryIcons = {
        camera: '<svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z" /></svg>',
        lens: '<svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7" /></svg>',
        video: '<svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z" /></svg>',
        audio: '<svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11a7 7 0 01-7 7m0 0a7 7 0 01-7-7m7 7v4m0 0H8m4 0h4m-4-8a3 3 0 01-3-3V5a3 3 0 116 0v6a3 3 0 01-3 3z" /></svg>',
        tripod: '<svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" /></svg>',
        light: '<svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z" /></svg>',
        accessory: '<svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4" /></svg>'
      };

      // Color classes
      const colorClasses = {
        blue: 'bg-blue-900/30 border-blue-800/50 text-blue-400',
        green: 'bg-green-900/30 border-green-800/50 text-green-400',
        purple: 'bg-purple-900/30 border-purple-800/50 text-purple-400',
        yellow: 'bg-yellow-900/30 border-yellow-800/50 text-yellow-400',
        red: 'bg-red-900/30 border-red-800/50 text-red-400',
        indigo: 'bg-indigo-900/30 border-indigo-800/50 text-indigo-400',
        orange: 'bg-orange-900/30 border-orange-800/50 text-orange-400',
        teal: 'bg-teal-900/30 border-teal-800/50 text-teal-400'
      };

      // Render categories grid
      function renderCategories() {
        const grid = document.getElementById('categories-grid');
        grid.innerHTML = categories.map(cat => `
          <div class="bg-neutral-900 border border-neutral-800 rounded-2xl p-6 card-hover animate-fade-in">
            <div class="flex items-start justify-between mb-4">
              <div class="w-14 h-14 ${colorClasses[cat.color]} rounded-xl flex items-center justify-center border">
                ${categoryIcons[cat.icon] || categoryIcons.accessory}
              </div>
              <div class="flex gap-2">
                <button onclick="editCategory(${cat.id})" class="p-2 text-neutral-400 hover:text-white hover:bg-neutral-800 rounded transition-colors" title="Edit">
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                  </svg>
                </button>
                <button onclick="deleteCategory(${cat.id})" class="p-2 text-neutral-400 hover:text-red-400 hover:bg-neutral-800 rounded transition-colors" title="Delete">
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                  </svg>
                </button>
              </div>
            </div>
            <h3 class="text-lg font-semibold text-white mb-2">${cat.name}</h3>
            <p class="text-sm text-neutral-400 mb-4 line-clamp-2">${cat.description}</p>
            <div class="flex items-center justify-between pt-4 border-t border-neutral-800">
              <div class="text-sm">
                <span class="text-neutral-500">Items: </span>
                <span class="font-medium text-white">${cat.itemCount}</span>
              </div>
              <span class="badge ${cat.status === 'active' ? 'badge-success' : 'badge-danger'}">${capitalizeFirst(cat.status)}</span>
            </div>
          </div>
        `).join('');
      }

      function openCategoryModal(categoryId = null) {
        if (categoryId) {
          alert(`Edit category ${categoryId} would open here (not implemented in demo)`);
        } else {
          alert('Add category functionality would open here (not implemented in demo)');
        }
      }

      function editCategory(categoryId) {
        openCategoryModal(categoryId);
      }

      function deleteCategory(categoryId) {
        if (confirm('Are you sure you want to delete this category?')) {
          alert(`Category ${categoryId} would be deleted (not implemented in demo)`);
        }
      }

      // Chain for categories section
      const originalShowSection2 = showSection;

      // Initialize categories when section becomes visible
      const originalShowSection3 = originalShowSection2;
      showSection = function(sectionId) {
        originalShowSection3(sectionId);
        if (sectionId === 'categories') {
          renderCategories();
        }
      };

      // ============================================
      // TOOLS & STOCK (INVENTORY) MANAGEMENT
      // ============================================

      // Sample inventory data (40 items)
      const inventory = [
        { id: 1, name: "Sony Alpha A7 IV", brand: "Sony", category: "mirrorless", price: 99, status: "available", stock: 5, totalStock: 10, image: "images/sony-a7iv.jpg" },
        { id: 2, name: "Canon EOS R5", brand: "Canon", category: "mirrorless", price: 129, status: "available", stock: 3, totalStock: 8, image: "images/canon-r5.jpg" },
        { id: 3, name: "Fujifilm X-T5", brand: "Fujifilm", category: "mirrorless", price: 79, status: "rented", stock: 0, totalStock: 6, image: "images/fujifilm-xt5.jpg" },
        { id: 4, name: "Nikon Z8", brand: "Nikon", category: "mirrorless", price: 119, status: "maintenance", stock: 0, totalStock: 4, image: "images/nikon-z8.jpg" },
        { id: 5, name: "Sony FE 24-70mm f/2.8 GM", brand: "Sony", category: "lens", price: 49, status: "available", stock: 8, totalStock: 12, image: "images/sony-24-70mm.jpg" },
        { id: 6, name: "Canon RF 70-200mm f/2.8L IS", brand: "Canon", category: "lens", price: 59, status: "available", stock: 6, totalStock: 10, image: "images/canon-70-200mm.jpg" },
        { id: 7, name: "Panasonic GH6", brand: "Panasonic", category: "video", price: 89, status: "available", stock: 4, totalStock: 7, image: "images/panasonic-gh6.jpg" },
        { id: 8, name: "Sigma fp L", brand: "Sigma", category: "mirrorless", price: 69, status: "available", stock: 2, totalStock: 5, image: "images/sigma-fp-l.jpg" },
        { id: 9, name: "Sony A7 III", brand: "Sony", category: "mirrorless", price: 89, status: "rented", stock: 0, totalStock: 9, image: "images/sony-a7iii.jpg" },
        { id: 10, name: "Canon EOS R6 Mark II", brand: "Canon", category: "mirrorless", price: 109, status: "available", stock: 7, totalStock: 11, image: "images/canon-r6ii.jpg" },
        { id: 11, name: "Fujifilm X-S20", brand: "Fujifilm", category: "mirrorless", price: 79, status: "maintenance", stock: 0, totalStock: 5, image: "images/fujifilm-xs20.jpg" },
        { id: 12, name: "Nikon Z6 II", brand: "Nikon", category: "mirrorless", price: 99, status: "available", stock: 3, totalStock: 6, image: "images/nikon-z6ii.jpg" },
        { id: 13, name: "Sony FE 50mm f/1.4 GM", brand: "Sony", category: "lens", price: 79, status: "available", stock: 10, totalStock: 15, image: "images/sony-50mm-f1.4.jpg" },
        { id: 14, name: "Canon RF 85mm f/1.2L", brand: "Canon", category: "lens", price: 99, status: "available", stock: 5, totalStock: 8, image: "images/canon-85mm-f1.2.jpg" },
        { id: 15, name: "Nikon Z 70-200mm f/2.8 VR S", brand: "Nikon", category: "lens", price: 89, status: "rented", stock: 0, totalStock: 6, image: "images/nikon-70-200mm.jpg" },
        { id: 16, name: "Panasonic Lumix S5 II", brand: "Panasonic", category: "mirrorless", price: 99, status: "available", stock: 4, totalStock: 7, image: "images/panasonic-s5ii.jpg" },
        { id: 17, name: "Sigma 18-35mm f/1.8 DC HSM", brand: "Sigma", category: "lens", price: 59, status: "available", stock: 7, totalStock: 11, image: "images/sigma-18-35mm.jpg" },
        { id: 18, name: "Fujifilm GFX100 II", brand: "Fujifilm", category: "mirrorless", price: 199, status: "maintenance", stock: 0, totalStock: 3, image: "images/fujifilm-gfx100ii.jpg" },
        { id: 19, name: "Sony A7C", brand: "Sony", category: "mirrorless", price: 79, status: "available", stock: 6, totalStock: 9, image: "images/placeholder.jpg" },
        { id: 20, name: "Canon EOS R7", brand: "Canon", category: "mirrorless", price: 69, status: "available", stock: 8, totalStock: 12, image: "images/placeholder.jpg" },
        { id: 21, name: "Fujifilm X-H2S", brand: "Fujifilm", category: "mirrorless", price: 99, status: "rented", stock: 0, totalStock: 5, image: "images/placeholder.jpg" },
        { id: 22, name: "Nikon Z5", brand: "Nikon", category: "mirrorless", price: 69, status: "available", stock: 4, totalStock: 7, image: "images/placeholder.jpg" },
        { id: 23, name: "Sony FE 70-200mm f/2.8 GM OSS II", brand: "Sony", category: "lens", price: 99, status: "available", stock: 5, totalStock: 8, image: "images/placeholder.jpg" },
        { id: 24, name: "Canon RF 50mm f/1.2L", brand: "Canon", category: "lens", price: 89, status: "available", stock: 6, totalStock: 10, image: "images/placeholder.jpg" },
        { id: 25, name: "Sigma 35mm f/1.4 DG DN Art", brand: "Sigma", category: "lens", price: 49, status: "available", stock: 9, totalStock: 14, image: "images/placeholder.jpg" },
        { id: 26, name: "Tamron 28-75mm f/2.8 Di III VXD G2", brand: "Tamron", category: "lens", price: 59, status: "maintenance", stock: 0, totalStock: 6, image: "images/placeholder.jpg" },
        { id: 27, name: "Sony ZV-E10", brand: "Sony", category: "video", price: 59, status: "available", stock: 7, totalStock: 10, image: "images/placeholder.jpg" },
        { id: 28, name: "Canon EOS R50", brand: "Canon", category: "mirrorless", price: 49, status: "available", stock: 10, totalStock: 15, image: "images/placeholder.jpg" },
        { id: 29, name: "Fujifilm X-S10", brand: "Fujifilm", category: "mirrorless", price: 69, status: "rented", stock: 0, totalStock: 6, image: "images/placeholder.jpg" },
        { id: 30, name: "Nikon Z30", brand: "Nikon", category: "video", price: 59, status: "available", stock: 5, totalStock: 8, image: "images/placeholder.jpg" },
        { id: 31, name: "Panasonic GH5 II", brand: "Panasonic", category: "video", price: 79, status: "available", stock: 3, totalStock: 5, image: "images/placeholder.jpg" },
        { id: 32, name: "Sony FX3", brand: "Sony", category: "video", price: 129, status: "available", stock: 4, totalStock: 6, image: "images/placeholder.jpg" },
        { id: 33, name: "Canon EOS C70", brand: "Canon", category: "video", price: 199, status: "maintenance", stock: 0, totalStock: 3, image: "images/placeholder.jpg" },
        { id: 34, name: "Rode VideoMic Pro+", brand: "Rode", category: "audio", price: 29, status: "available", stock: 12, totalStock: 20, image: "images/placeholder.jpg" },
        { id: 35, name: "Zoom H1n", brand: "Zoom", category: "audio", price: 19, status: "available", stock: 8, totalStock: 12, image: "images/placeholder.jpg" },
        { id: 36, name: "Manfrotto 504X Head + 645 Tripod", brand: "Manfrotto", category: "tripod", price: 39, status: "available", stock: 6, totalStock: 9, image: "images/placeholder.jpg" },
        { id: 37, name: "DJI RS 3 Pro", brand: "DJI", category: "accessory", price: 79, status: "available", stock: 5, totalStock: 8, image: "images/placeholder.jpg" },
        { id: 38, name: "Godox AD600 Pro", brand: "Godox", category: "lighting", price: 89, status: "available", stock: 4, totalStock: 6, image: "images/placeholder.jpg" },
        { id: 39, name: "Sony ECM-B1M", brand: "Sony", category: "audio", price: 39, status: "available", stock: 7, totalStock: 11, image: "images/placeholder.jpg" },
        { id: 40, name: "Canon Speedlite EL-1", brand: "Canon", category: "lighting", price: 69, status: "available", stock: 3, totalStock: 5, image: "images/placeholder.jpg" }
      ];

      let filteredInventory = [...inventory];
      let inventoryCurrentPage = 1;
      const inventoryPerPage = 8;

      // Render inventory table
      function renderInventoryTable() {
        const tbody = document.getElementById('inventory-table-body');
        const start = (inventoryCurrentPage - 1) * inventoryPerPage;
        const end = start + inventoryPerPage;
        const pageItems = filteredInventory.slice(start, end);

        tbody.innerHTML = pageItems.map(item => `
          <tr class="table-row-hover transition-colors">
            <td class="px-6 py-4">
              <div class="flex items-center gap-3">
                <div class="w-16 h-16 bg-neutral-800 rounded-lg overflow-hidden border border-neutral-700 flex-shrink-0">
                  <img src="${item.image}" alt="${escapeHtml(item.name)}" class="w-full h-full object-cover" onerror="this.src='images/placeholder.jpg'">
                </div>
                <div>
                  <p class="text-sm font-medium text-white">${escapeHtml(item.name)}</p>
                  <p class="text-xs text-neutral-500">${escapeHtml(item.brand)}</p>
                </div>
              </div>
            </td>
            <td class="px-6 py-4">
              <span class="badge badge-info">${capitalizeFirst(item.category)}</span>
            </td>
            <td class="px-6 py-4">
              <span class="badge ${getInventoryStatusBadgeClass(item.status)}">${capitalizeFirst(item.status)}</span>
            </td>
            <td class="px-6 py-4 text-sm font-medium text-white">$${item.price}<span class="text-xs text-neutral-500">/day</span></td>
            <td class="px-6 py-4">
              <div class="flex items-center gap-2">
                <div class="text-sm">
                  <span class="font-medium text-white">${item.stock}</span>
                  <span class="text-neutral-500">/</span>
                  <span class="text-neutral-400">${item.totalStock}</span>
                </div>
                <div class="w-16 bg-neutral-800 rounded-full h-2">
                  <div class="h-2 rounded-full ${item.stock === 0 ? 'bg-red-500' : item.stock <= item.totalStock * 0.3 ? 'bg-yellow-500' : 'bg-green-500'}" style="width: ${(item.stock / item.totalStock) * 100}%"></div>
                </div>
              </div>
            </td>
            <td class="px-6 py-4 text-right">
              <div class="flex items-center justify-end gap-2">
                <button onclick="editInventory(${item.id})" class="p-2 text-neutral-400 hover:text-white hover:bg-neutral-800 rounded transition-colors" title="Edit">
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                  </svg>
                </button>
                <button onclick="viewInventory(${item.id})" class="p-2 text-neutral-400 hover:text-white hover:bg-neutral-800 rounded transition-colors" title="View">
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                  </svg>
                </button>
              </div>
            </td>
          </tr>
        `).join('');

        document.getElementById('inventory-shown').textContent = pageItems.length;
        document.getElementById('inventory-total').textContent = filteredInventory.length;

        renderInventoryPagination();
      }

      // Get inventory status badge class
      function getInventoryStatusBadgeClass(status) {
        switch(status) {
          case 'available': return 'badge-success';
          case 'rented': return 'badge-warning';
          case 'maintenance': return 'badge-danger';
          default: return 'badge-info';
        }
      }

      // Render pagination
      function renderInventoryPagination() {
        const totalPages = Math.ceil(filteredInventory.length / inventoryPerPage);
        const container = document.getElementById('inventory-page-numbers');
        const prevBtn = document.getElementById('inventory-prev');
        const nextBtn = document.getElementById('inventory-next');

        container.innerHTML = '';

        for (let i = 1; i <= totalPages; i++) {
          const btn = document.createElement('button');
          btn.className = `px-3 py-2 text-sm font-medium border rounded-lg transition-colors ${i === inventoryCurrentPage ? 'bg-white text-black border-neutral-700' : 'bg-neutral-800 border-neutral-700 text-neutral-300 hover:bg-neutral-700'}`;
          btn.textContent = i;
          btn.addEventListener('click', () => goToInventoryPage(i));
          container.appendChild(btn);
        }

        prevBtn.disabled = inventoryCurrentPage === 1;
        nextBtn.disabled = inventoryCurrentPage === totalPages || totalPages === 0;
      }

      // Go to inventory page
      function goToInventoryPage(page) {
        const totalPages = Math.ceil(filteredInventory.length / inventoryPerPage);
        if (page < 1 || page > totalPages) return;
        inventoryCurrentPage = page;
        renderInventoryTable();
      }

      // Filter inventory
      function filterInventory() {
        const searchTerm = document.getElementById('inventory-search').value.toLowerCase();
        const categoryFilter = document.getElementById('category-filter').value;
        const statusFilter = document.getElementById('status-filter').value;

        filteredInventory = inventory.filter(item => {
          const matchesSearch = item.name.toLowerCase().includes(searchTerm) || item.brand.toLowerCase().includes(searchTerm);
          const matchesCategory = categoryFilter === '' || item.category === categoryFilter;
          const matchesStatus = statusFilter === '' || item.status === statusFilter;
          return matchesSearch && matchesCategory && matchesStatus;
        });

        inventoryCurrentPage = 1;
        renderInventoryTable();
      }

      // Event listeners for filters
      document.getElementById('inventory-search').addEventListener('input', filterInventory);
      document.getElementById('category-filter').addEventListener('change', filterInventory);
      document.getElementById('status-filter').addEventListener('change', filterInventory);

      document.getElementById('inventory-prev').addEventListener('click', () => goToInventoryPage(inventoryCurrentPage - 1));
      document.getElementById('inventory-next').addEventListener('click', () => goToInventoryPage(inventoryCurrentPage + 1));

      // Inventory modal functions (placeholder)
      function openInventoryModal() {
        alert('Add equipment functionality would open here (not implemented in demo)');
      }

      function editInventory(itemId) {
        alert(`Edit equipment ${itemId} would open here (not implemented in demo)`);
      }

      function viewInventory(itemId) {
        alert(`View equipment ${itemId} details would open here (not implemented in demo)`);
      }

      // Initialize inventory when section becomes visible
      const originalShowSection4 = originalShowSection3;
      showSection = function(sectionId) {
        originalShowSection4(sectionId);
        if (sectionId === 'tools-stock') {
          renderInventoryTable();
        }
      };

      // ============================================
      // TRANSACTIONS MANAGEMENT
      // ============================================

      // Sample transactions data (50 transactions)
      const transactions = [
        { id: "TRX001", customer: "John Doe", equipment: "Sony Alpha A7 IV", startDate: "2024-03-27", endDate: "2024-03-30", days: 3, amount: 297, status: "completed" },
        { id: "TRX002", customer: "Jane Smith", equipment: "Canon EOS R5", startDate: "2024-03-30", endDate: "2024-04-02", days: 3, amount: 387, status: "pending" },
        { id: "TRX003", customer: "Mike Johnson", equipment: "Fujifilm X-T5", startDate: "2024-03-28", endDate: "2024-03-31", days: 3, amount: 237, status: "completed" },
        { id: "TRX004", customer: "Sarah Wilson", equipment: "Sony FE 24-70mm f/2.8 GM", startDate: "2024-03-25", endDate: "2024-03-28", days: 3, amount: 147, status: "completed" },
        { id: "TRX005", customer: "Tom Brown", equipment: "Canon RF 70-200mm f/2.8L IS", startDate: "2024-03-29", endDate: "2024-04-05", days: 7, amount: 413, status: "pending" },
        { id: "TRX006", customer: "Emily Davis", equipment: "Panasonic GH6", startDate: "2024-03-20", endDate: "2024-03-23", days: 3, amount: 267, status: "completed" },
        { id: "TRX007", customer: "Robert Miller", equipment: "Sigma fp L", startDate: "2024-03-26", endDate: "2024-03-29", days: 3, amount: 207, status: "completed" },
        { id: "TRX008", customer: "Lisa Anderson", equipment: "Sony A7 III", startDate: "2024-03-30", endDate: "2024-04-06", days: 7, amount: 623, status: "pending" },
        { id: "TRX009", customer: "David Taylor", equipment: "Canon EOS R6 Mark II", startDate: "2024-03-15", endDate: "2024-03-18", days: 3, amount: 327, status: "completed" },
        { id: "TRX010", customer: "Maria Garcia", equipment: "Fujifilm X-S20", startDate: "2024-03-28", endDate: "2024-04-04", days: 7, amount: 553, status: "overdue" },
        { id: "TRX011", customer: "James Wilson", equipment: "Nikon Z6 II", startDate: "2024-03-22", endDate: "2024-03-25", days: 3, amount: 297, status: "completed" },
        { id: "TRX012", customer: "Jennifer White", equipment: "Sony FE 50mm f/1.4 GM", startDate: "2024-03-29", endDate: "2024-04-01", days: 3, amount: 237, status: "pending" },
        { id: "TRX013", customer: "Chris Martin", equipment: "Canon RF 85mm f/1.2L", startDate: "2024-03-25", endDate: "2024-03-28", days: 3, amount: 297, status: "cancelled" },
        { id: "TRX014", customer: "Amanda Lee", equipment: "Nikon Z 70-200mm f/2.8 VR S", startDate: "2024-03-27", endDate: "2024-04-03", days: 7, amount: 623, status: "completed" },
        { id: "TRX015", customer: "Kevin Chen", equipment: "Panasonic Lumix S5 II", startDate: "2024-03-30", endDate: "2024-04-02", days: 3, amount: 297, status: "pending" },
        { id: "TRX016", customer: "Stephanie Brown", equipment: "Sony Alpha A7 IV", startDate: "2024-03-26", endDate: "2024-03-29", days: 3, amount: 297, status: "completed" },
        { id: "TRX017", customer: "Daniel Kim", equipment: "Canon EOS R5", startDate: "2024-03-24", endDate: "2024-03-27", days: 3, amount: 387, status: "completed" },
        { id: "TRX018", customer: "Michelle Rodriguez", equipment: "Fujifilm X-T5", startDate: "2024-03-23", endDate: "2024-03-26", days: 3, amount: 237, status: "completed" },
        { id: "TRX019", customer: "Andrew Taylor", equipment: "Sony FE 24-70mm f/2.8 GM", startDate: "2024-03-22", endDate: "2024-03-25", days: 3, amount: 147, status: "completed" },
        { id: "TRX020", customer: "Olivia Martinez", equipment: "Canon RF 70-200mm f/2.8L IS", startDate: "2024-03-21", endDate: "2024-03-28", days: 7, amount: 413, status: "completed" },
        { id: "TRX021", customer: "Ryan Thomas", equipment: "Panasonic GH6", startDate: "2024-03-20", endDate: "2024-03-23", days: 3, amount: 267, status: "completed" },
        { id: "TRX022", customer: "Sophia Jackson", equipment: "Sigma fp L", startDate: "2024-03-19", endDate: "2024-03-22", days: 3, amount: 207, status: "completed" },
        { id: "TRX023", customer: "Matthew White", equipment: "Sony A7 III", startDate: "2024-03-18", endDate: "2024-03-25", days: 7, amount: 623, status: "completed" },
        { id: "TRX024", customer: "Isabella Harris", equipment: "Canon EOS R6 Mark II", startDate: "2024-03-17", endDate: "2024-03-20", days: 3, amount: 327, status: "completed" },
        { id: "TRX025", customer: "Joshua Clark", equipment: "Fujifilm X-S20", startDate: "2024-03-16", endDate: "2024-03-23", days: 7, amount: 553, status: "overdue" },
        { id: "TRX026", customer: "Mia Lewis", equipment: "Nikon Z6 II", startDate: "2024-03-15", endDate: "2024-03-18", days: 3, amount: 297, status: "completed" },
        { id: "TRX027", customer: "David Walker", equipment: "Sony FE 50mm f/1.4 GM", startDate: "2024-03-14", endDate: "2024-03-17", days: 3, amount: 237, status: "completed" },
        { id: "TRX028", customer: "Charlotte Hall", equipment: "Canon RF 85mm f/1.2L", startDate: "2024-03-13", endDate: "2024-03-16", days: 3, amount: 297, status: "completed" },
        { id: "TRX029", customer: "Joseph Young", equipment: "Nikon Z 70-200mm f/2.8 VR S", startDate: "2024-03-12", endDate: "2024-03-19", days: 7, amount: 623, status: "completed" },
        { id: "TRX030", customer: "Jennifer White", equipment: "Panasonic Lumix S5 II", startDate: "2024-03-11", endDate: "2024-03-14", days: 3, amount: 297, status: "completed" },
        { id: "TRX031", customer: "Chris Martin", equipment: "Sony Alpha A7 IV", startDate: "2024-03-10", endDate: "2024-03-13", days: 3, amount: 297, status: "completed" },
        { id: "TRX032", customer: "Amanda Lee", equipment: "Canon EOS R5", startDate: "2024-03-09", endDate: "2024-03-12", days: 3, amount: 387, status: "completed" },
        { id: "TRX033", customer: "Kevin Chen", equipment: "Fujifilm X-T5", startDate: "2024-03-08", endDate: "2024-03-11", days: 3, amount: 237, status: "completed" },
        { id: "TRX034", customer: "Stephanie Brown", equipment: "Sony FE 24-70mm f/2.8 GM", startDate: "2024-03-07", endDate: "2024-03-10", days: 3, amount: 147, status: "completed" },
        { id: "TRX035", customer: "Daniel Kim", equipment: "Canon RF 70-200mm f/2.8L IS", startDate: "2024-03-06", endDate: "2024-03-13", days: 7, amount: 413, status: "completed" },
        { id: "TRX036", customer: "Michelle Rodriguez", equipment: "Panasonic GH6", startDate: "2024-03-05", endDate: "2024-03-08", days: 3, amount: 267, status: "completed" },
        { id: "TRX037", customer: "Andrew Taylor", equipment: "Sigma fp L", startDate: "2024-03-04", endDate: "2024-03-07", days: 3, amount: 207, status: "completed" },
        { id: "TRX038", customer: "Olivia Martinez", equipment: "Sony A7 III", startDate: "2024-03-03", endDate: "2024-03-10", days: 7, amount: 623, status: "completed" },
        { id: "TRX039", customer: "Ryan Thomas", equipment: "Canon EOS R6 Mark II", startDate: "2024-03-02", endDate: "2024-03-05", days: 3, amount: 327, status: "completed" },
        { id: "TRX040", customer: "Sophia Jackson", equipment: "Fujifilm X-S20", startDate: "2024-03-01", endDate: "2024-03-08", days: 7, amount: 553, status: "overdue" },
        { id: "TRX041", customer: "Matthew White", equipment: "Nikon Z6 II", startDate: "2024-02-28", endDate: "2024-03-02", days: 3, amount: 297, status: "completed" },
        { id: "TRX042", customer: "Isabella Harris", equipment: "Sony FE 50mm f/1.4 GM", startDate: "2024-02-27", endDate: "2024-03-01", days: 3, amount: 237, status: "completed" },
        { id: "TRX043", customer: "Joshua Clark", equipment: "Canon RF 85mm f/1.2L", startDate: "2024-02-26", endDate: "2024-02-29", days: 3, amount: 297, status: "completed" },
        { id: "TRX044", customer: "Mia Lewis", equipment: "Nikon Z 70-200mm f/2.8 VR S", startDate: "2024-02-25", endDate: "2024-03-03", days: 7, amount: 623, status: "completed" },
        { id: "TRX045", customer: "David Walker", equipment: "Panasonic Lumix S5 II", startDate: "2024-02-24", endDate: "2024-02-27", days: 3, amount: 297, status: "completed" },
        { id: "TRX046", customer: "Charlotte Hall", equipment: "Sony Alpha A7 IV", startDate: "2024-02-23", endDate: "2024-02-26", days: 3, amount: 297, status: "completed" },
        { id: "TRX047", customer: "Joseph Young", equipment: "Canon EOS R5", startDate: "2024-02-22", endDate: "2024-02-25", days: 3, amount: 387, status: "completed" },
        { id: "TRX048", customer: "Jennifer White", equipment: "Fujifilm X-T5", startDate: "2024-02-21", endDate: "2024-02-24", days: 3, amount: 237, status: "completed" },
        { id: "TRX049", customer: "Chris Martin", equipment: "Sony FE 24-70mm f/2.8 GM", startDate: "2024-02-20", endDate: "2024-02-23", days: 3, amount: 147, status: "completed" },
        { id: "TRX050", customer: "Amanda Lee", equipment: "Canon RF 70-200mm f/2.8L IS", startDate: "2024-02-19", endDate: "2024-02-26", days: 7, amount: 413, status: "completed" }
      ];

      let filteredTransactions = [...transactions];
      let transactionsCurrentPage = 1;
      const transactionsPerPage = 8;

      // Render transactions table
      function renderTransactionsTable() {
        const tbody = document.getElementById('transactions-table-body');
        const start = (transactionsCurrentPage - 1) * transactionsPerPage;
        const end = start + transactionsPerPage;
        const pageTransactions = filteredTransactions.slice(start, end);

        tbody.innerHTML = pageTransactions.map(trx => `
          <tr class="table-row-hover transition-colors">
            <td class="px-6 py-4">
              <span class="text-sm font-mono font-medium text-white">${trx.id}</span>
            </td>
            <td class="px-6 py-4">
              <div>
                <p class="text-sm font-medium text-white">${trx.customer}</p>
              </div>
            </td>
            <td class="px-6 py-4">
              <div class="flex items-center gap-2">
                <div class="w-10 h-10 bg-neutral-800 rounded overflow-hidden flex-shrink-0">
                  <img src="images/placeholder.jpg" alt="${escapeHtml(trx.equipment)}" class="w-full h-full object-cover">
                </div>
                <span class="text-sm text-neutral-300 truncate max-w-[150px]">${trx.equipment}</span>
              </div>
            </td>
            <td class="px-6 py-4">
              <div class="text-sm">
                <p class="text-neutral-300">${formatDate(trx.startDate)} - ${formatDate(trx.endDate)}</p>
                <p class="text-xs text-neutral-500">${trx.days} day${trx.days > 1 ? 's' : ''}</p>
              </div>
            </td>
            <td class="px-6 py-4 text-sm font-semibold text-white">$${trx.amount}</td>
            <td class="px-6 py-4">
              <span class="badge ${getTransactionStatusBadgeClass(trx.status)}">${capitalizeFirst(trx.status)}</span>
            </td>
            <td class="px-6 py-4 text-right">
              <div class="flex items-center justify-end gap-2">
                <button onclick="viewTransaction('${trx.id}')" class="p-2 text-neutral-400 hover:text-white hover:bg-neutral-800 rounded transition-colors" title="View Details">
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                  </svg>
                </button>
                <button onclick="editTransaction('${trx.id}')" class="p-2 text-neutral-400 hover:text-white hover:bg-neutral-800 rounded transition-colors" title="Edit">
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                  </svg>
                </button>
              </div>
            </td>
          </tr>
        `).join('');

        document.getElementById('transactions-shown').textContent = pageTransactions.length;
        document.getElementById('transactions-total').textContent = filteredTransactions.length;

        renderTransactionsPagination();
      }

      // Get transaction status badge class
      function getTransactionStatusBadgeClass(status) {
        switch(status) {
          case 'completed': return 'badge-success';
          case 'pending': return 'badge-warning';
          case 'cancelled': return 'badge-danger';
          case 'overdue': return 'badge-danger';
          default: return 'badge-info';
        }
      }

      // Render pagination
      function renderTransactionsPagination() {
        const totalPages = Math.ceil(filteredTransactions.length / transactionsPerPage);
        const container = document.getElementById('transactions-page-numbers');
        const prevBtn = document.getElementById('transactions-prev');
        const nextBtn = document.getElementById('transactions-next');

        container.innerHTML = '';

        for (let i = 1; i <= totalPages; i++) {
          const btn = document.createElement('button');
          btn.className = `px-3 py-2 text-sm font-medium border rounded-lg transition-colors ${i === transactionsCurrentPage ? 'bg-white text-black border-neutral-700' : 'bg-neutral-800 border-neutral-700 text-neutral-300 hover:bg-neutral-700'}`;
          btn.textContent = i;
          btn.addEventListener('click', () => goToTransactionsPage(i));
          container.appendChild(btn);
        }

        prevBtn.disabled = transactionsCurrentPage === 1;
        nextBtn.disabled = transactionsCurrentPage === totalPages || totalPages === 0;
      }

      // Go to transactions page
      function goToTransactionsPage(page) {
        const totalPages = Math.ceil(filteredTransactions.length / transactionsPerPage);
        if (page < 1 || page > totalPages) return;
        transactionsCurrentPage = page;
        renderTransactionsTable();
      }

      // Filter transactions
      function filterTransactions() {
        const searchTerm = document.getElementById('transaction-search').value.toLowerCase();
        const statusFilter = document.getElementById('status-filter').value;
        const dateFilter = document.getElementById('date-filter').value;

        filteredTransactions = transactions.filter(trx => {
          const matchesSearch = trx.id.toLowerCase().includes(searchTerm) ||
                               trx.customer.toLowerCase().includes(searchTerm) ||
                               trx.equipment.toLowerCase().includes(searchTerm);
          const matchesStatus = statusFilter === '' || trx.status === statusFilter;
          
          // Date filtering
          let matchesDate = true;
          if (dateFilter) {
            const trxDate = new Date(trx.startDate);
            const now = new Date();
            const today = new Date(now.getFullYear(), now.getMonth(), now.getDate());
            
            switch(dateFilter) {
              case 'today':
                matchesDate = trxDate >= today && trxDate < new Date(today.getTime() + 24 * 60 * 60 * 1000);
                break;
              case 'week':
                const weekFromNow = new Date(today.getTime() + 7 * 24 * 60 * 60 * 1000);
                matchesDate = trxDate >= today && trxDate < weekFromNow;
                break;
              case 'month':
                matchesDate = trxDate.getMonth() === now.getMonth() && trxDate.getFullYear() === now.getFullYear();
                break;
              case 'year':
                matchesDate = trxDate.getFullYear() === now.getFullYear();
                break;
            }
          }
          
          return matchesSearch && matchesStatus && matchesDate;
        });

        transactionsCurrentPage = 1;
        renderTransactionsTable();
      }

      // Event listeners for filters
      document.getElementById('transaction-search').addEventListener('input', filterTransactions);
      document.getElementById('status-filter').addEventListener('change', filterTransactions);
      document.getElementById('date-filter').addEventListener('change', filterTransactions);

      document.getElementById('transactions-prev').addEventListener('click', () => goToTransactionsPage(transactionsCurrentPage - 1));
      document.getElementById('transactions-next').addEventListener('click', () => goToTransactionsPage(transactionsCurrentPage + 1));

      // Transaction actions (placeholder)
      function viewTransaction(trxId) {
        alert(`View transaction ${trxId} details would open here (not implemented in demo)`);
      }

      function editTransaction(trxId) {
        alert(`Edit transaction ${trxId} would open here (not implemented in demo)`);
      }

      // Initialize transactions when section becomes visible
      const originalShowSection5 = originalShowSection4;
      showSection = function(sectionId) {
        originalShowSection5(sectionId);
        if (sectionId === 'transactions') {
          renderTransactionsTable();
        }
      };

      // ============================================
      // ACTIVITY LOG
      // ============================================

      // Sample activity data (50 activities)
      const activities = [
        { id: 1, type: "transaction", user: "John Doe", action: "Created rental order", target: "Sony Alpha A7 IV", details: "3-day rental, $297", timestamp: "2024-03-30 14:30:00", icon: "shopping-cart", color: "blue" },
        { id: 2, type: "user", user: "Admin", action: "Created new user", target: "Sarah Wilson", details: "Role: User, Status: Pending", timestamp: "2024-03-30 13:15:00", icon: "user-plus", color: "green" },
        { id: 3, type: "inventory", user: "System", action: "Stock updated", target: "Canon EOS R5", details: "Quantity changed: 4 â†’ 3", timestamp: "2024-03-30 12:00:00", icon: "package", color: "purple" },
        { id: 4, type: "transaction", user: "Jane Smith", action: "Completed rental", target: "Fujifilm X-T5", details: "Returned in good condition", timestamp: "2024-03-30 10:45:00", icon: "check-circle", color: "green" },
        { id: 5, type: "security", user: "System", action: "Login detected", target: "Admin User", details: "IP: 192.168.1.100", timestamp: "2024-03-30 09:30:00", icon: "shield", color: "yellow" },
        { id: 6, type: "transaction", user: "Mike Johnson", action: "Created rental order", target: "Sony FE 24-70mm f/2.8 GM", details: "5-day rental, $245", timestamp: "2024-03-29 16:20:00", icon: "shopping-cart", color: "blue" },
        { id: 7, type: "inventory", user: "Staff", action: "Equipment maintenance", target: "Nikon Z8", details: "Status changed to maintenance", timestamp: "2024-03-29 14:10:00", icon: "wrench", color: "orange" },
        { id: 8, type: "user", user: "Admin", action: "Updated user role", target: "Tom Brown", details: "Role changed: staff â†’ user", timestamp: "2024-03-29 11:00:00", icon: "user", color: "purple" },
        { id: 9, type: "transaction", user: "Emily Davis", action: "Cancelled rental", target: "Panasonic GH6", details: "Reason: Schedule conflict", timestamp: "2024-03-29 09:45:00", icon: "x-circle", color: "red" },
        { id: 10, type: "system", user: "System", action: "Backup completed", target: "Database", details: "Daily backup successful", timestamp: "2024-03-28 23:00:00", icon: "database", color: "indigo" },
        { id: 11, type: "transaction", user: "Robert Miller", action: "Created rental order", target: "Sigma fp L", details: "4-day rental, $276", timestamp: "2024-03-28 17:30:00", icon: "shopping-cart", color: "blue" },
        { id: 12, type: "inventory", user: "System", action: "Low stock alert", target: "Fujifilm GFX100 II", details: "Only 0/3 units available", timestamp: "2024-03-28 15:00:00", icon: "alert", color: "red" },
        { id: 13, type: "user", user: "Admin", action: "Approved user", target: "Lisa Anderson", details: "Account activated", timestamp: "2024-03-28 12:20:00", icon: "user-check", color: "green" },
        { id: 14, type: "security", user: "System", action: "Failed login attempt", target: "Unknown", details: "IP: 10.0.0.50 - Blocked", timestamp: "2024-03-28 10:15:00", icon: "shield", color: "red" },
        { id: 15, type: "transaction", user: "David Taylor", action: "Completed rental", target: "Canon EOS R6 Mark II", details: "Returned with minor scratch", timestamp: "2024-03-27 18:00:00", icon: "check-circle", color: "green" },
        { id: 16, type: "transaction", user: "Maria Garcia", action: "Created rental order", target: "Sony Alpha A7 IV", details: "2-day rental, $198", timestamp: "2024-03-27 15:30:00", icon: "shopping-cart", color: "blue" },
        { id: 17, type: "inventory", user: "Staff", action: "Added new equipment", target: "Canon EOS R7", details: "5 units added to inventory", timestamp: "2024-03-27 13:00:00", icon: "package", color: "purple" },
        { id: 18, type: "user", user: "Admin", action: "Updated user status", target: "Jennifer White", details: "Status changed to active", timestamp: "2024-03-27 10:30:00", icon: "user", color: "purple" },
        { id: 19, type: "transaction", user: "James Wilson", action: "Completed rental", target: "Nikon Z6 II", details: "Returned in excellent condition", timestamp: "2024-03-26 16:45:00", icon: "check-circle", color: "green" },
        { id: 20, type: "security", user: "System", action: "Login detected", target: "Staff User", details: "IP: 192.168.1.105", timestamp: "2024-03-26 09:15:00", icon: "shield", color: "yellow" },
        { id: 21, type: "transaction", user: "Chris Martin", action: "Created rental order", target: "Canon RF 85mm f/1.2L", details: "3-day rental, $297", timestamp: "2024-03-25 14:20:00", icon: "shopping-cart", color: "blue" },
        { id: 22, type: "inventory", user: "System", action: "Stock updated", target: "Sony FE 50mm f/1.4 GM", details: "Quantity changed: 12 â†’ 10", timestamp: "2024-03-25 11:00:00", icon: "package", color: "purple" },
        { id: 23, type: "user", user: "Admin", action: "Created new user", target: "Amanda Lee", details: "Role: User, Status: Pending", timestamp: "2024-03-25 09:45:00", icon: "user-plus", color: "green" },
        { id: 24, type: "transaction", user: "Kevin Chen", action: "Cancelled rental", target: "Panasonic Lumix S5 II", details: "Reason: Equipment unavailable", timestamp: "2024-03-24 16:30:00", icon: "x-circle", color: "red" },
        { id: 25, type: "system", user: "System", action: "Backup completed", target: "Database", details: "Daily backup successful", timestamp: "2024-03-24 23:00:00", icon: "database", color: "indigo" },
        { id: 26, type: "transaction", user: "Stephanie Brown", action: "Completed rental", target: "Sigma fp L", details: "Returned with accessories", timestamp: "2024-03-24 14:15:00", icon: "check-circle", color: "green" },
        { id: 27, type: "inventory", user: "Staff", action: "Equipment maintenance", target: "Fujifilm X-S20", details: "Sensor cleaning completed", timestamp: "2024-03-24 10:30:00", icon: "wrench", color: "orange" },
        { id: 28, type: "security", user: "System", action: "Failed login attempt", target: "Unknown", details: "IP: 10.0.0.62 - Blocked", timestamp: "2024-03-23 22:45:00", icon: "shield", color: "red" },
        { id: 29, type: "user", user: "Admin", action: "Updated user role", target: "Daniel Kim", details: "Role changed: user â†’ staff", timestamp: "2024-03-23 15:20:00", icon: "user", color: "purple" },
        { id: 30, type: "transaction", user: "Michelle Rodriguez", action: "Created rental order", target: "Canon EOS R5", details: "5-day rental, $645", timestamp: "2024-03-23 12:00:00", icon: "shopping-cart", color: "blue" },
        { id: 31, type: "inventory", user: "System", action: "Low stock alert", target: "Nikon Z8", details: "Only 0/4 units available", timestamp: "2024-03-22 16:00:00", icon: "alert", color: "red" },
        { id: 32, type: "transaction", user: "Andrew Taylor", action: "Completed rental", target: "Sony A7 III", details: "Returned with minor scuff", timestamp: "2024-03-22 13:30:00", icon: "check-circle", color: "green" },
        { id: 33, type: "user", user: "Admin", action: "Approved user", target: "Olivia Martinez", details: "Account activated", timestamp: "2024-03-22 10:15:00", icon: "user-check", color: "green" },
        { id: 34, type: "security", user: "System", action: "Login detected", target: "Admin User", details: "IP: 192.168.1.100", timestamp: "2024-03-21 08:30:00", icon: "shield", color: "yellow" },
        { id: 35, type: "transaction", user: "Ryan Thomas", action: "Created rental order", target: "Fujifilm X-T5", details: "4-day rental, $316", timestamp: "2024-03-20 17:45:00", icon: "shopping-cart", color: "blue" },
        { id: 36, type: "inventory", user: "Staff", action: "Added new equipment", target: "Sony ZV-E10", details: "8 units added to inventory", timestamp: "2024-03-20 14:00:00", icon: "package", color: "purple" },
        { id: 37, type: "transaction", user: "Sophia Jackson", action: "Cancelled rental", target: "Canon RF 70-200mm f/2.8L IS", details: "Reason: Change of plans", timestamp: "2024-03-20 09:20:00", icon: "x-circle", color: "red" },
        { id: 38, type: "system", user: "System", action: "Backup completed", target: "Database", details: "Daily backup successful", timestamp: "2024-03-19 23:00:00", icon: "database", color: "indigo" },
        { id: 39, type: "transaction", user: "Matthew White", action: "Completed rental", target: "Panasonic GH6", details: "Returned in good condition", timestamp: "2024-03-19 16:00:00", icon: "check-circle", color: "green" },
        { id: 40, type: "inventory", user: "System", action: "Stock updated", target: "Sigma 18-35mm f/1.8", details: "Quantity changed: 9 â†’ 7", timestamp: "2024-03-19 11:30:00", icon: "package", color: "purple" },
        { id: 41, type: "user", user: "Admin", action: "Created new user", target: "Isabella Harris", details: "Role: User, Status: Active", timestamp: "2024-03-19 09:00:00", icon: "user-plus", color: "green" },
        { id: 42, type: "security", user: "System", action: "Failed login attempt", target: "Unknown", details: "IP: 10.0.0.75 - Blocked", timestamp: "2024-03-18 21:15:00", icon: "shield", color: "red" },
        { id: 43, type: "transaction", user: "Joshua Clark", action: "Created rental order", target: "Nikon Z6 II", details: "3-day rental, $297", timestamp: "2024-03-18 15:45:00", icon: "shopping-cart", color: "blue" },
        { id: 44, type: "inventory", user: "Staff", action: "Equipment maintenance", target: "Canon EOS R6 Mark II", details: "Firmware update", timestamp: "2024-03-18 12:00:00", icon: "wrench", color: "orange" },
        { id: 45, type: "user", user: "Admin", action: "Updated user status", target: "Mia Lewis", details: "Status changed to inactive", timestamp: "2024-03-18 10:30:00", icon: "user", color: "purple" },
        { id: 46, type: "transaction", user: "David Walker", action: "Completed rental", target: "Sony FE 50mm f/1.4 GM", details: "Returned with case", timestamp: "2024-03-17 18:00:00", icon: "check-circle", color: "green" },
        { id: 47, type: "transaction", user: "Charlotte Hall", action: "Created rental order", target: "Canon RF 85mm f/1.2L", details: "2-day rental, $198", timestamp: "2024-03-17 14:20:00", icon: "shopping-cart", color: "blue" },
        { id: 48, type: "inventory", user: "System", action: "Low stock alert", target: "Panasonic GH6", details: "Only 1/7 units available", timestamp: "2024-03-17 10:00:00", icon: "alert", color: "red" },
        { id: 49, type: "user", user: "Admin", action: "Approved user", target: "Joseph Young", details: "Account activated", timestamp: "2024-03-16 12:30:00", icon: "user-check", color: "green" },
        { id: 50, type: "transaction", user: "Jennifer White", action: "Completed rental", target: "Sigma fp L", details: "Returned in perfect condition", timestamp: "2024-03-16 09:45:00", icon: "check-circle", color: "green" }
      ];

      let filteredActivities = [...activities];
      let activitiesCurrentPage = 1;
      const activitiesPerPage = 10;

      // Activity icons
      const activityIcons = {
        'shopping-cart': '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" /></svg>',
        'user-plus': '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" /></svg>',
        'package': '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" /></svg>',
        'check-circle': '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>',
        'shield': '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" /></svg>',
        'wrench': '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /></svg>',
        'user': '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" /></svg>',
        'x-circle': '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>',
        'database': '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4" /></svg>',
        'alert': '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>',
        'user-check': '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /></svg>'
      };

      // Color classes for icons
      const activityColorClasses = {
        blue: 'bg-blue-900/30 text-blue-400 border-blue-800/50',
        green: 'bg-green-900/30 text-green-400 border-green-800/50',
        purple: 'bg-purple-900/30 text-purple-400 border-purple-800/50',
        yellow: 'bg-yellow-900/30 text-yellow-400 border-yellow-800/50',
        orange: 'bg-orange-900/30 text-orange-400 border-orange-800/50',
        red: 'bg-red-900/30 text-red-400 border-red-800/50',
        indigo: 'bg-indigo-900/30 text-indigo-400 border-indigo-800/50'
      };

      // Render activity timeline
      function renderActivityTimeline() {
        const timeline = document.getElementById('activity-timeline');
        const start = (activitiesCurrentPage - 1) * activitiesPerPage;
        const end = start + activitiesPerPage;
        const pageActivities = filteredActivities.slice(start, end);

        timeline.innerHTML = pageActivities.map(activity => `
          <div class="flex gap-4 pb-6 border-b border-neutral-800 last:border-b-0 animate-fade-in">
            <!-- Icon -->
            <div class="flex-shrink-0">
              <div class="w-10 h-10 rounded-full ${activityColorClasses[activity.color]} flex items-center justify-center border">
                ${activityIcons[activity.icon] || activityIcons.alert}
              </div>
            </div>
            
            <!-- Content -->
            <div class="flex-1 min-w-0">
              <div class="flex items-start justify-between gap-2 mb-1">
                <div>
                  <p class="text-sm font-medium text-white">${activity.action}</p>
                  <p class="text-xs text-neutral-500">
                    by ${activity.user} â€¢ ${formatDateTime(activity.timestamp)}
                  </p>
                </div>
                <span class="badge badge-info text-xs capitalize">${activity.type}</span>
              </div>
              <div class="bg-neutral-800/50 rounded-lg p-3 mt-2">
                <p class="text-sm text-neutral-300">
                  <span class="font-medium">Target:</span> ${activity.target}
                </p>
                <p class="text-sm text-neutral-400 mt-1">
                  ${activity.details}
                </p>
              </div>
            </div>
          </div>
        `).join('');

        document.getElementById('activity-shown').textContent = pageActivities.length;
        document.getElementById('activity-total').textContent = filteredActivities.length;

        renderActivityPagination();
      }

      // Render pagination
      function renderActivityPagination() {
        const totalPages = Math.ceil(filteredActivities.length / activitiesPerPage);
        const container = document.getElementById('activity-page-numbers');
        const prevBtn = document.getElementById('activity-prev');
        const nextBtn = document.getElementById('activity-next');

        container.innerHTML = '';

        for (let i = 1; i <= totalPages; i++) {
          const btn = document.createElement('button');
          btn.className = `px-3 py-2 text-sm font-medium border rounded-lg transition-colors ${i === activitiesCurrentPage ? 'bg-white text-black border-neutral-700' : 'bg-neutral-800 border-neutral-700 text-neutral-300 hover:bg-neutral-700'}`;
          btn.textContent = i;
          btn.addEventListener('click', () => goToActivityPage(i));
          container.appendChild(btn);
        }

        prevBtn.disabled = activitiesCurrentPage === 1;
        nextBtn.disabled = activitiesCurrentPage === totalPages || totalPages === 0;
      }

      // Go to activity page
      function goToActivityPage(page) {
        const totalPages = Math.ceil(filteredActivities.length / activitiesPerPage);
        if (page < 1 || page > totalPages) return;
        activitiesCurrentPage = page;
        renderActivityTimeline();
      }

      // Filter activities
      function filterActivities() {
        const searchTerm = document.getElementById('activity-search').value.toLowerCase();
        const typeFilter = document.getElementById('activity-type-filter').value;
        const dateFilter = document.getElementById('activity-date-filter').value;

        filteredActivities = activities.filter(activity => {
          const matchesSearch = activity.action.toLowerCase().includes(searchTerm) ||
                               activity.user.toLowerCase().includes(searchTerm) ||
                               activity.target.toLowerCase().includes(searchTerm);
          const matchesType = typeFilter === '' || activity.type === typeFilter;
          
          // Date filtering
          let matchesDate = true;
          if (dateFilter) {
            const activityDate = new Date(activity.timestamp);
            const now = new Date();
            const today = new Date(now.getFullYear(), now.getMonth(), now.getDate());
            
            switch(dateFilter) {
              case 'today':
                matchesDate = activityDate >= today && activityDate < new Date(today.getTime() + 24 * 60 * 60 * 1000);
                break;
              case 'week':
                const weekFromNow = new Date(today.getTime() + 7 * 24 * 60 * 60 * 1000);
                matchesDate = activityDate >= today && activityDate < weekFromNow;
                break;
              case 'month':
                matchesDate = activityDate.getMonth() === now.getMonth() && activityDate.getFullYear() === now.getFullYear();
                break;
            }
          }
          
          return matchesSearch && matchesType && matchesDate;
        });

        activitiesCurrentPage = 1;
        renderActivityTimeline();
      }

      // Event listeners for filters
      document.getElementById('activity-search').addEventListener('input', filterActivities);
      document.getElementById('activity-type-filter').addEventListener('change', filterActivities);
      document.getElementById('activity-date-filter').addEventListener('change', filterActivities);

      document.getElementById('activity-prev').addEventListener('click', () => goToActivityPage(activitiesCurrentPage - 1));
      document.getElementById('activity-next').addEventListener('click', () => goToActivityPage(activitiesCurrentPage + 1));

      // Initialize activity log when section becomes visible
      const originalShowSection6 = originalShowSection5;
      showSection = function(sectionId) {
        originalShowSection6(sectionId);
        if (sectionId === 'activity-log') {
          renderActivityTimeline();
        }
      };

      // ============================================
      // REPORTS & ANALYTICS
      // ============================================

      let mainChart = null;
      let categoryChart = null;
      let topEquipmentChart = null;

      // Sample report data (30 days)
      const revenueData = {
        labels: ['Day 1', 'Day 5', 'Day 10', 'Day 15', 'Day 20', 'Day 25', 'Day 30'],
        values: [1200, 1900, 1500, 2200, 2800, 2400, 3200]
      };

      const userGrowthData = {
        labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
        values: [800, 950, 1100, 1250, 1400, 1600]
      };

      const inventoryData = {
        labels: ['Mirrorless', 'DSLR', 'Lenses', 'Video', 'Audio', 'Tripods', 'Lighting', 'Accessories'],
        values: [42, 18, 156, 67, 34, 89, 45, 203]
      };

      const transactionVolumeData = {
        labels: ['Day 1', 'Day 5', 'Day 10', 'Day 15', 'Day 20', 'Day 25', 'Day 30'],
        values: [15, 22, 18, 25, 30, 28, 35]
      };

      const topEquipmentData = {
        labels: ['Sony A7 IV', 'Canon R5', 'Fujifilm X-T5', 'Nikon Z8', 'Sigma fp L'],
        values: [45, 38, 32, 28, 25]
      };

      // Generate report based on type and date range
      function generateReport() {
        const reportType = document.getElementById('report-type').value;
        const dateRange = document.getElementById('report-date-range').value;
        
        // Update summary stats based on report type
        updateSummaryStats(reportType);
        
        // Update charts
        updateCharts(reportType);
        
        // Update data table
        updateReportTable(reportType);
        
        // Show success notification (could be enhanced with toast)
        console.log(`Report generated: ${reportType}, Date range: ${dateRange}`);
      }

      // Update summary statistics
      function updateSummaryStats(reportType) {
        const stats = {
          revenue: { total: '$45,280', change: '+15%', changeClass: 'text-green-400' },
          users: { total: '1,248', change: '+12%', changeClass: 'text-green-400' },
          inventory: { total: '654', change: '+8%', changeClass: 'text-green-400' },
          transactions: { total: '567', change: '+24%', changeClass: 'text-green-400' }
        };

        const selectedStats = stats[reportType] || stats.revenue;

        // Update based on report type
        if (reportType === 'revenue') {
          document.getElementById('report-total-revenue').textContent = selectedStats.total;
          document.getElementById('report-total-revenue').nextElementSibling.textContent = selectedStats.change;
          document.getElementById('report-total-revenue').nextElementSibling.className = `text-xs ${selectedStats.changeClass} mt-2`;
        } else if (reportType === 'users') {
          document.getElementById('report-active-users').textContent = selectedStats.total;
          document.getElementById('report-active-users').nextElementSibling.textContent = selectedStats.change;
          document.getElementById('report-active-users').nextElementSibling.className = `text-xs ${selectedStats.changeClass} mt-2`;
        } else if (reportType === 'inventory') {
          // Update inventory stat
          document.getElementById('report-total-transactions').textContent = selectedStats.total;
          document.getElementById('report-total-transactions').nextElementSibling.textContent = selectedStats.change;
          document.getElementById('report-total-transactions').nextElementSibling.className = `text-xs ${selectedStats.changeClass} mt-2`;
        } else if (reportType === 'transactions') {
          document.getElementById('report-total-transactions').textContent = selectedStats.total;
          document.getElementById('report-total-transactions').nextElementSibling.textContent = selectedStats.change;
          document.getElementById('report-total-transactions').nextElementSibling.className = `text-xs ${selectedStats.changeClass} mt-2`;
        }
      }

      // Update charts based on report type
      function updateCharts(reportType) {
        // Destroy existing charts
        if (mainChart) mainChart.destroy();
        if (categoryChart) categoryChart.destroy();
        if (topEquipmentChart) topEquipmentChart.destroy();

        // Main chart (line chart)
        const mainCtx = document.getElementById('mainChart').getContext('2d');
        let mainData, mainLabel;

        switch(reportType) {
          case 'revenue':
            mainData = revenueData.values;
            mainLabel = 'Revenue ($)';
            break;
          case 'users':
            mainData = userGrowthData.values;
            mainLabel = 'Users';
            break;
          case 'inventory':
            mainData = inventoryData.values;
            mainLabel = 'Items';
            break;
          case 'transactions':
            mainData = transactionVolumeData.values;
            mainLabel = 'Transactions';
            break;
          default:
            mainData = revenueData.values;
            mainLabel = 'Revenue ($)';
        }

        mainChart = new Chart(mainCtx, {
          type: 'line',
          data: {
            labels: reportType === 'inventory' ? inventoryData.labels : (reportType === 'users' ? userGrowthData.labels : revenueData.labels),
            datasets: [{
              label: mainLabel,
              data: mainData,
              borderColor: '#ffffff',
              backgroundColor: 'rgba(255, 255, 255, 0.1)',
              fill: true,
              tension: 0.4,
              pointBackgroundColor: '#ffffff',
              pointBorderColor: '#000000',
              pointBorderWidth: 2,
              pointRadius: 4,
              pointHoverRadius: 6
            }]
          },
          options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
              legend: {
                display: false
              }
            },
            scales: {
              x: {
                grid: {
                  color: 'rgba(255, 255, 255, 0.1)'
                },
                ticks: {
                  color: '#9ca3af'
                }
              },
              y: {
                grid: {
                  color: 'rgba(255, 255, 255, 0.1)'
                },
                ticks: {
                  color: '#9ca3af'
                }
              }
            }
          }
        });

        // Category distribution chart (doughnut)
        const categoryCtx = document.getElementById('categoryChart').getContext('2d');
        categoryChart = new Chart(categoryCtx, {
          type: 'doughnut',
          data: {
            labels: inventoryData.labels,
            datasets: [{
              data: inventoryData.values,
              backgroundColor: [
                'rgba(59, 130, 246, 0.8)',   // blue
                'rgba(34, 197, 94, 0.8)',    // green
                'rgba(168, 85, 247, 0.8)',   // purple
                'rgba(251, 191, 36, 0.8)',   // yellow
                'rgba(239, 68, 68, 0.8)',    // red
                'rgba(99, 102, 241, 0.8)',   // indigo
                'rgba(249, 115, 22, 0.8)',   // orange
                'rgba(20, 184, 166, 0.8)'    // teal
              ],
              borderColor: '#000000',
              borderWidth: 2
            }]
          },
          options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
              legend: {
                position: 'right',
                labels: {
                  color: '#9ca3af',
                  padding: 15,
                  font: {
                    size: 11
                  }
                }
              }
            }
          }
        });

        // Top equipment chart (horizontal bar)
        const topEquipmentCtx = document.getElementById('topEquipmentChart').getContext('2d');
        topEquipmentChart = new Chart(topEquipmentCtx, {
          type: 'bar',
          data: {
            labels: topEquipmentData.labels,
            datasets: [{
              label: 'Rentals',
              data: topEquipmentData.values,
              backgroundColor: 'rgba(59, 130, 246, 0.8)',
              borderColor: 'rgba(59, 130, 246, 1)',
              borderWidth: 1
            }]
          },
          options: {
            responsive: true,
            maintainAspectRatio: false,
            indexAxis: 'y',
            plugins: {
              legend: {
                display: false
              }
            },
            scales: {
              x: {
                grid: {
                  color: 'rgba(255, 255, 255, 0.1)'
                },
                ticks: {
                  color: '#9ca3af'
                }
              },
              y: {
                grid: {
                  display: false
                },
                ticks: {
                  color: '#9ca3af'
                }
              }
            }
          }
        });
      }

      // Update report data table
      function updateReportTable(reportType) {
        const tbody = document.getElementById('report-table-body');
        
        // Generate sample data based on report type
        let tableData = [];
        
        if (reportType === 'revenue') {
          tableData = [
            { date: '2024-03-30', metric: 'Daily Revenue', value: '$3,200', change: '+8%', positive: true },
            { date: '2024-03-29', metric: 'Daily Revenue', value: '$2,400', change: '-3%', positive: false },
            { date: '2024-03-28', metric: 'Daily Revenue', value: '$2,800', change: '+12%', positive: true },
            { date: '2024-03-27', metric: 'Daily Revenue', value: '$2,200', change: '+5%', positive: true },
            { date: '2024-03-26', metric: 'Daily Revenue', value: '$1,500', change: '-2%', positive: false }
          ];
        } else if (reportType === 'users') {
          tableData = [
            { date: '2024-03-30', metric: 'New Registrations', value: '24', change: '+15%', positive: true },
            { date: '2024-03-29', metric: 'New Registrations', value: '18', change: '+8%', positive: true },
            { date: '2024-03-28', metric: 'New Registrations', value: '22', change: '+20%', positive: true },
            { date: '2024-03-27', metric: 'New Registrations', value: '15', change: '-5%', positive: false },
            { date: '2024-03-26', metric: 'New Registrations', value: '19', change: '+12%', positive: true }
          ];
        } else if (reportType === 'inventory') {
          tableData = [
            { date: '2024-03-30', metric: 'Items Added', value: '12', change: '+20%', positive: true },
            { date: '2024-03-29', metric: 'Items Removed', value: '5', change: '-10%', positive: false },
            { date: '2024-03-28', metric: 'Items Added', value: '8', change: '+5%', positive: true },
            { date: '2024-03-27', metric: 'Items Added', value: '15', change: '+25%', positive: true },
            { date: '2024-03-26', metric: 'Items Removed', value: '3', change: '-2%', positive: false }
          ];
        } else {
          tableData = [
            { date: '2024-03-30', metric: 'Completed', value: '35', change: '+18%', positive: true },
            { date: '2024-03-29', metric: 'Completed', value: '28', change: '+10%', positive: true },
            { date: '2024-03-28', metric: 'Completed', value: '25', change: '+8%', positive: true },
            { date: '2024-03-27', metric: 'Completed', value: '22', change: '-5%', positive: false },
            { date: '2024-03-26', metric: 'Completed', value: '18', change: '+3%', positive: true }
          ];
        }

        tbody.innerHTML = tableData.map(row => `
          <tr class="table-row-hover transition-colors">
            <td class="px-6 py-4 text-sm text-neutral-300">${row.date}</td>
            <td class="px-6 py-4 text-sm text-neutral-300">${row.metric}</td>
            <td class="px-6 py-4 text-sm font-semibold text-white">${row.value}</td>
            <td class="px-6 py-4">
              <span class="text-sm ${row.positive ? 'text-green-400' : 'text-red-400'}">
                ${row.change}
              </span>
            </td>
          </tr>
        `).join('');
      }

      // Export report functionality
      function exportReport(format) {
        const reportType = document.getElementById('report-type').value;
        const dateRange = document.getElementById('report-date-range').value;
        
        // In a real application, this would generate and download a file
        // For demo purposes, we'll show an alert
        alert(`Exporting ${reportType} report as ${format.toUpperCase()}...\n\nIn a production environment, this would:\n- Generate a ${format.toUpperCase()} file with the selected data\n- Include charts and tables\n- Trigger a download to the user's computer`);
        
        // Example implementation for CSV export:
        if (format === 'csv') {
          const csvContent = "data:text/csv;charset=utf-8,Date,Metric,Value,Change\n2024-03-30,Daily Revenue,3200,+8%\n2024-03-29,Daily Revenue,2400,-3%";
          const encodedUri = encodeURI(csvContent);
          const link = document.createElement("a");
          link.setAttribute("href", encodedUri);
          link.setAttribute("download", `report-${reportType}-${new Date().toISOString().split('T')[0]}.csv`);
          document.body.appendChild(link);
          link.click();
          document.body.removeChild(link);
        }
      }

      // Toggle custom date range visibility
      document.getElementById('report-date-range').addEventListener('change', function() {
        const customRange = document.getElementById('custom-date-range');
        if (this.value === 'custom') {
          customRange.classList.remove('hidden');
          customRange.classList.add('flex');
        } else {
          customRange.classList.add('hidden');
          customRange.classList.remove('flex');
        }
      });

      // Initialize reports when section becomes visible
      const originalShowSection7 = originalShowSection6;
      showSection = function(sectionId) {
        originalShowSection7(sectionId);
        if (sectionId === 'reports') {
          // Initialize charts with default data
          generateReport();
        }
      };

      // ============================================
      // CRUD OPERATIONS & DATA PERSISTENCE
      // ============================================

      // Generate unique ID
      function generateId(array) {
        return array.length > 0 ? Math.max(...array.map(item => item.id)) + 1 : 1;
      }

      // Activity logging
      function logActivity(type, user, action, target, details) {
        const iconMap = {
          'transaction': 'shopping-cart',
          'user': 'user',
          'inventory': 'package',
          'system': 'database',
          'security': 'shield'
        };
        const colorMap = {
          'transaction': 'blue',
          'user': 'purple',
          'inventory': 'green',
          'system': 'indigo',
          'security': 'red'
        };

        activities.unshift({
          id: generateId(activities),
          type: type,
          user: user,
          action: action,
          target: target,
          details: details,
          timestamp: new Date().toISOString().replace('T', ' ').substring(0, 19),
          icon: iconMap[type] || 'alert',
          color: colorMap[type] || 'yellow'
        });

        // Keep only last 100 activities
        if (activities.length > 100) {
          activities.pop();
        }

        // Refresh activity log if visible
        if (document.getElementById('activity-log').classList.contains('hidden') === false) {
          renderActivityTimeline();
        }
      }

      // ============================================
      // USERS CRUD
      // ============================================

      // Open user modal
      function openUserModal(userId = null) {
        const modal = document.getElementById('user-modal');
        const form = document.getElementById('user-form');
        const title = document.getElementById('user-modal-title');
        
        form.reset();
        document.getElementById('user-id').value = '';

        if (userId) {
          const user = users.find(u => u.id === userId);
          if (user) {
            title.textContent = 'Edit User';
            document.getElementById('user-id').value = user.id;
            document.getElementById('user-name').value = user.name;
            document.getElementById('user-email').value = user.email;
            document.getElementById('user-role').value = user.role;
            document.getElementById('user-status').value = user.status;
          }
        } else {
          title.textContent = 'Add User';
        }

        modal.classList.remove('hidden');
      }

      // Close user modal
      function closeUserModal() {
        document.getElementById('user-modal').classList.add('hidden');
      }

      // Save user
      document.getElementById('user-form').addEventListener('submit', function(e) {
        e.preventDefault();
        
        const id = document.getElementById('user-id').value;
        const name = document.getElementById('user-name').value;
        const email = document.getElementById('user-email').value;
        const role = document.getElementById('user-role').value;
        const status = document.getElementById('user-status').value;

        if (id) {
          // Edit existing user
          const user = users.find(u => u.id === parseInt(id));
          if (user) {
            user.name = name;
            user.email = email;
            user.role = role;
            user.status = status;
            logActivity('user', 'Admin', 'Updated user', name, `Role: ${role}, Status: ${status}`);
          }
        } else {
          // Add new user
          const newUser = {
            id: generateId(users),
            name: name,
            email: email,
            role: role,
            status: status,
            joined: new Date().toISOString().split('T')[0],
            lastActive: 'Never'
          };
          users.push(newUser);
          logActivity('user', 'Admin', 'Created user', name, `Role: ${role}, Status: ${status}`);
        }

        closeUserModal();
        renderUsersTable();
      });

      function editUser(userId) {
        openUserModal(userId);
      }

      function deleteUser(userId) {
        if (confirm('Are you sure you want to delete this user?')) {
          const user = users.find(u => u.id === userId);
          if (user) {
            const userIndex = users.findIndex(u => u.id === userId);
            if (userIndex !== -1) {
              users.splice(userIndex, 1);
              logActivity('user', 'Admin', 'Deleted user', user.name, 'User removed from system');
              renderUsersTable();
            }
          }
        }
      }

      // ============================================
      // CATEGORIES CRUD
      // ============================================

      // Open category modal
      function openCategoryModal(categoryId = null) {
        const modal = document.getElementById('category-modal');
        const form = document.getElementById('category-form');
        const title = document.getElementById('category-modal-title');
        
        form.reset();
        document.getElementById('category-id').value = '';

        if (categoryId) {
          const category = categories.find(c => c.id === categoryId);
          if (category) {
            title.textContent = 'Edit Category';
            document.getElementById('category-id').value = category.id;
            document.getElementById('category-name').value = category.name;
            document.getElementById('category-description').value = category.description;
            document.getElementById('category-icon').value = category.icon;
            document.getElementById('category-color').value = category.color;
            document.getElementById('category-status').value = category.status;
          }
        } else {
          title.textContent = 'Add Category';
        }

        modal.classList.remove('hidden');
      }

      // Close category modal
      function closeCategoryModal() {
        document.getElementById('category-modal').classList.add('hidden');
      }

      // Save category
      document.getElementById('category-form').addEventListener('submit', function(e) {
        e.preventDefault();
        
        const id = document.getElementById('category-id').value;
        const name = document.getElementById('category-name').value;
        const description = document.getElementById('category-description').value;
        const icon = document.getElementById('category-icon').value;
        const color = document.getElementById('category-color').value;
        const status = document.getElementById('category-status').value;

        if (id) {
          // Edit existing category
          const category = categories.find(c => c.id === parseInt(id));
          if (category) {
            category.name = name;
            category.description = description;
            category.icon = icon;
            category.color = color;
            category.status = status;
            logActivity('inventory', 'Admin', 'Updated category', name, `Status: ${status}`);
          }
        } else {
          // Add new category
          const newCategory = {
            id: generateId(categories),
            name: name,
            description: description,
            icon: icon,
            color: color,
            itemCount: 0,
            status: status
          };
          categories.push(newCategory);
          logActivity('inventory', 'Admin', 'Created category', name, `Status: ${status}`);
        }

        closeCategoryModal();
        renderCategories();
      });

      function editCategory(categoryId) {
        openCategoryModal(categoryId);
      }

      function deleteCategory(categoryId) {
        if (confirm('Are you sure you want to delete this category?')) {
          const category = categories.find(c => c.id === categoryId);
          if (category) {
            const categoryIndex = categories.findIndex(c => c.id === categoryId);
            if (categoryIndex !== -1) {
              categories.splice(categoryIndex, 1);
              logActivity('inventory', 'Admin', 'Deleted category', category.name, 'Category removed');
              renderCategories();
            }
          }
        }
      }

      // ============================================
      // INVENTORY CRUD
      // ============================================

      // Populate equipment dropdown for transactions
      function populateEquipmentDropdown() {
        const select = document.getElementById('transaction-equipment');
        select.innerHTML = '<option value="">Select Equipment</option>' +
          inventory.map(item => `<option value="${item.id}">${item.name} (${item.brand})</option>`).join('');
      }

      // Open inventory modal
      function openInventoryModal(itemId = null) {
        const modal = document.getElementById('inventory-modal');
        const form = document.getElementById('inventory-form');
        const title = document.getElementById('inventory-modal-title');
        
        form.reset();
        document.getElementById('inventory-id').value = '';

        if (itemId) {
          const item = inventory.find(i => i.id === itemId);
          if (item) {
            title.textContent = 'Edit Equipment';
            document.getElementById('inventory-id').value = item.id;
            document.getElementById('inventory-name').value = item.name;
            document.getElementById('inventory-brand').value = item.brand;
            document.getElementById('inventory-category').value = item.category;
            document.getElementById('inventory-status').value = item.status;
            document.getElementById('inventory-price').value = item.price;
            document.getElementById('inventory-total-stock').value = item.totalStock;
            document.getElementById('inventory-stock').value = item.stock;
          }
        } else {
          title.textContent = 'Add Equipment';
        }

        modal.classList.remove('hidden');
      }

      // Close inventory modal
      function closeInventoryModal() {
        document.getElementById('inventory-modal').classList.add('hidden');
      }

      // Save inventory item
      document.getElementById('inventory-form').addEventListener('submit', function(e) {
        e.preventDefault();
        
        const id = document.getElementById('inventory-id').value;
        const name = document.getElementById('inventory-name').value;
        const brand = document.getElementById('inventory-brand').value;
        const category = document.getElementById('inventory-category').value;
        const status = document.getElementById('inventory-status').value;
        const price = parseFloat(document.getElementById('inventory-price').value);
        const totalStock = parseInt(document.getElementById('inventory-total-stock').value);
        const stock = parseInt(document.getElementById('inventory-stock').value);

        if (id) {
          // Edit existing item
          const item = inventory.find(i => i.id === parseInt(id));
          if (item) {
            item.name = name;
            item.brand = brand;
            item.category = category;
            item.status = status;
            item.price = price;
            item.totalStock = totalStock;
            item.stock = stock;
            logActivity('inventory', 'Admin', 'Updated equipment', name, `Stock: ${stock}/${totalStock}, Status: ${status}`);
          }
        } else {
          // Add new item
          const newItem = {
            id: generateId(inventory),
            name: name,
            brand: brand,
            category: category,
            status: status,
            price: price,
            stock: stock,
            totalStock: totalStock,
            image: 'images/placeholder.jpg'
          };
          inventory.push(newItem);
          logActivity('inventory', 'Admin', 'Added equipment', name, `Stock: ${stock}/${totalStock}`);
        }

        closeInventoryModal();
        renderInventoryTable();
        populateEquipmentDropdown();
      });

      function editInventory(itemId) {
        openInventoryModal(itemId);
      }

      function viewInventory(itemId) {
        const item = inventory.find(i => i.id === itemId);
        if (item) {
          alert(`Equipment Details:\n\nName: ${item.name}\nBrand: ${item.brand}\nCategory: ${capitalizeFirst(item.category)}\nStatus: ${capitalizeFirst(item.status)}\nDaily Rate: $${item.price}\nStock: ${item.stock}/${item.totalStock}`);
        }
      }

      // ============================================
      // TRANSACTIONS CRUD
      // ============================================

      // Open transaction modal
      function openTransactionModal(trxId = null) {
        const modal = document.getElementById('transaction-modal');
        const form = document.getElementById('transaction-form');
        const title = document.getElementById('transaction-modal-title');
        
        form.reset();
        document.getElementById('transaction-id').value = '';
        populateEquipmentDropdown();

        if (trxId) {
          const trx = transactions.find(t => t.id === trxId);
          if (trx) {
            title.textContent = 'Edit Transaction';
            document.getElementById('transaction-id').value = trx.id;
            document.getElementById('transaction-customer').value = trx.customer;
            document.getElementById('transaction-equipment').value = inventory.find(i => i.name === trx.equipment)?.id || '';
            document.getElementById('transaction-start-date').value = trx.startDate;
            document.getElementById('transaction-end-date').value = trx.endDate;
            document.getElementById('transaction-status').value = trx.status;
          }
        } else {
          title.textContent = 'Add Transaction';
        }

        modal.classList.remove('hidden');
      }

      // Close transaction modal
      function closeTransactionModal() {
        document.getElementById('transaction-modal').classList.add('hidden');
      }

      // Save transaction
      document.getElementById('transaction-form').addEventListener('submit', function(e) {
        e.preventDefault();
        
        const id = document.getElementById('transaction-id').value;
        const customer = document.getElementById('transaction-customer').value;
        const equipmentId = parseInt(document.getElementById('transaction-equipment').value);
        const startDate = document.getElementById('transaction-start-date').value;
        const endDate = document.getElementById('transaction-end-date').value;
        const status = document.getElementById('transaction-status').value;

        const equipmentItem = inventory.find(i => i.id === equipmentId);
        if (!equipmentItem) {
          alert('Please select valid equipment');
          return;
        }

        // Calculate days and amount
        const start = new Date(startDate);
        const end = new Date(endDate);
        const days = Math.ceil((end - start) / (1000 * 60 * 60 * 24)) + 1;
        const amount = days * equipmentItem.price;

        if (id) {
          // Edit existing transaction
          const trx = transactions.find(t => t.id === id);
          if (trx) {
            trx.customer = customer;
            trx.equipment = equipmentItem.name;
            trx.startDate = startDate;
            trx.endDate = endDate;
            trx.days = days;
            trx.amount = amount;
            trx.status = status;
            logActivity('transaction', 'Admin', 'Updated transaction', trx.id, `Customer: ${customer}, Status: ${status}`);
          }
        } else {
          // Add new transaction
          const newTrx = {
            id: 'TRX' + String(transactions.length + 1).padStart(3, '0'),
            customer: customer,
            equipment: equipmentItem.name,
            startDate: startDate,
            endDate: endDate,
            days: days,
            amount: amount,
            status: status
          };
          transactions.push(newTrx);
          logActivity('transaction', 'Admin', 'Created transaction', newTrx.id, `Customer: ${customer}, Amount: $${amount}`);
        }

        closeTransactionModal();
        renderTransactionsTable();
      });

      function viewTransaction(trxId) {
        const trx = transactions.find(t => t.id === trxId);
        if (trx) {
          alert(`Transaction Details:\n\nID: ${trx.id}\nCustomer: ${trx.customer}\nEquipment: ${trx.equipment}\nRental Period: ${formatDate(trx.startDate)} - ${formatDate(trx.endDate)}\nDays: ${trx.days}\nAmount: $${trx.amount}\nStatus: ${capitalizeFirst(trx.status)}`);
        }
      }

      function editTransaction(trxId) {
        openTransactionModal(trxId);
      }

      // Update "Add" buttons to open modals
      const originalOpenUserModal = openUserModal;
      const originalOpenCategoryModal = openCategoryModal;
      const originalOpenInventoryModal = openInventoryModal;

      // Override the alert-based modals with actual CRUD
      // (Already implemented above)

      // Initialize equipment dropdown when page loads
      document.addEventListener('DOMContentLoaded', function() {
        populateEquipmentDropdown();
      });

    
