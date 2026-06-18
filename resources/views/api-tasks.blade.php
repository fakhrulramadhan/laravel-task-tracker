<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>API Task Tracker</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">
    <div class="max-w-4xl mx-auto p-6">
        <h1 class="text-3xl font-bold text-gray-800 mb-8">API Task Tracker</h1>

        <div id="flashMessage" class="hidden mb-4 p-4 rounded-lg"></div>

        <div class="bg-white rounded-lg shadow-md p-6 mb-8">
            <h2 class="text-xl font-semibold text-gray-700 mb-4">Tambah Task Baru</h2>
            <form id="taskForm" class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-600 mb-1">Judul Task</label>
                    <input type="text" id="titleInput" required
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                           placeholder="Masukkan judul task">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-600 mb-1">Deskripsi</label>
                    <textarea id="descInput" rows="3"
                              class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                              placeholder="Masukkan deskripsi (opsional)"></textarea>
                </div>
                <button type="submit"
                        class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition">
                    Tambah Task
                </button>
            </form>
        </div>

        <div class="bg-white rounded-lg shadow-md p-4 mb-6 flex gap-3 items-center">
            <label class="text-sm font-medium text-gray-600">Filter Status:</label>
            <select id="statusFilter" class="px-3 py-2 border border-gray-300 rounded-lg text-sm">
                <option value="">Semua</option>
                <option value="pending">Pending</option>
                <option value="completed">Completed</option>
            </select>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6">
            <h2 class="text-xl font-semibold text-gray-700 mb-4">Daftar Tasks</h2>
            <div id="taskList" class="space-y-3">
                <p class="text-gray-500 text-center py-4">Memuat data...</p>
            </div>
        </div>
    </div>

    <script>
        const API_BASE = '/api/tasks';

        function showFlash(message, type = 'success') {
            const el = document.getElementById('flashMessage');
            el.classList.remove('hidden', 'bg-green-100', 'bg-red-100', 'text-green-800', 'text-red-800');
            el.classList.add(type === 'success' ? 'bg-green-100' : 'bg-red-100',
                           type === 'success' ? 'text-green-800' : 'text-red-800');
            el.textContent = message;
            setTimeout(() => el.classList.add('hidden'), 3000);
        }

        function renderTasks(tasks) {
            const container = document.getElementById('taskList');
            if (tasks.length === 0) {
                container.innerHTML = '<p class="text-gray-500 text-center py-4">Belum ada task.</p>';
                return;
            }
            container.innerHTML = tasks.map(task => `
                <div class="border border-gray-200 rounded-lg p-4 flex items-start justify-between gap-4 task-card" data-id="${task.id}">
                    <div class="flex-1">
                        <h3 class="font-semibold text-gray-800 ${task.status === 'completed' ? 'line-through text-gray-400' : ''}">
                            ${escapeHtml(task.title)}
                        </h3>
                        ${task.description ? `<p class="text-sm text-gray-500 mt-1">${escapeHtml(task.description)}</p>` : ''}
                        <span class="inline-block mt-2 text-xs font-medium px-2 py-1 rounded ${
                            task.status === 'completed'
                                ? 'bg-green-100 text-green-700'
                                : 'bg-yellow-100 text-yellow-700'
                        }">${task.status}</span>
                    </div>
                    <div class="flex gap-2 shrink-0">
                        <button onclick="toggleStatus(${task.id})"
                                class="px-3 py-1 text-sm rounded-lg transition ${
                                    task.status === 'pending'
                                        ? 'bg-green-500 text-white hover:bg-green-600'
                                        : 'bg-yellow-500 text-white hover:bg-yellow-600'
                                }">
                            ${task.status === 'pending' ? 'Selesai' : 'Pending'}
                        </button>
                        <button onclick="deleteTask(${task.id})"
                                class="px-3 py-1 text-sm bg-red-500 text-white rounded-lg hover:bg-red-600 transition">
                            Hapus
                        </button>
                    </div>
                </div>
            `).join('');
        }

        function escapeHtml(text) {
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }

        async function fetchTasks() {
            const status = document.getElementById('statusFilter').value;
            const url = status ? `${API_BASE}?status=${status}` : API_BASE;
            try {
                const res = await fetch(url);
                const result = await res.json();
                if (result.success) {
                    renderTasks(result.data);
                } else {
                    showFlash('Gagal memuat tasks', 'error');
                }
            } catch (err) {
                showFlash('Error: ' + err.message, 'error');
            }
        }

        async function addTask(title, description) {
            try {
                const res = await fetch(API_BASE, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                    body: JSON.stringify({ title, description }),
                });
                const result = await res.json();
                if (result.success) {
                    showFlash('Task berhasil ditambahkan!');
                    document.getElementById('taskForm').reset();
                    fetchTasks();
                } else {
                    const msg = result.errors ? Object.values(result.errors).flat().join(', ') : result.message;
                    showFlash('Gagal: ' + msg, 'error');
                }
            } catch (err) {
                showFlash('Error: ' + err.message, 'error');
            }
        }

        async function toggleStatus(id) {
            const card = document.querySelector(`.task-card[data-id="${id}"]`);
            const currentStatus = card ? card.querySelector('span').textContent.trim() : 'pending';
            const newStatus = currentStatus === 'pending' ? 'completed' : 'pending';
            try {
                const res = await fetch(`${API_BASE}/${id}`, {
                    method: 'PATCH',
                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                    body: JSON.stringify({ status: newStatus }),
                });
                const result = await res.json();
                if (result.success) {
                    showFlash(`Status task diubah ke "${newStatus}"`);
                    fetchTasks();
                } else {
                    showFlash('Gagal update status', 'error');
                }
            } catch (err) {
                showFlash('Error: ' + err.message, 'error');
            }
        }

        async function deleteTask(id) {
            if (!confirm('Yakin ingin menghapus task ini?')) return;
            try {
                const res = await fetch(`${API_BASE}/${id}`, {
                    method: 'DELETE',
                    headers: { 'Accept': 'application/json' },
                });
                const result = await res.json();
                if (result.success) {
                    showFlash('Task berhasil dihapus!');
                    fetchTasks();
                } else {
                    showFlash('Gagal menghapus task', 'error');
                }
            } catch (err) {
                showFlash('Error: ' + err.message, 'error');
            }
        }

        document.getElementById('taskForm').addEventListener('submit', function(e) {
            e.preventDefault();
            const title = document.getElementById('titleInput').value.trim();
            const description = document.getElementById('descInput').value.trim();
            if (!title) {
                showFlash('Judul task wajib diisi!', 'error');
                return;
            }
            addTask(title, description);
        });

        document.getElementById('statusFilter').addEventListener('change', fetchTasks);

        fetchTasks();
    </script>
</body>
</html>
