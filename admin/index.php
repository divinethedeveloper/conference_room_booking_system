
<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header('Location: ./login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Meeting Room Booking System</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
    :root {
        --primary-green: #2a6e4f;
        --primary-light: #449474;
        --accent-gold: #d4af37;
        --accent-light: #FFD700;
        --dark-grey: #2d3748;
        --light-grey: #f8fafc;
        --border-light: #e2e8f0;
        --success: #38a169;
        --danger: #e53e3e;
        --warning: #dd6b20;
    }

    * {
        box-sizing: border-box;
    }
    
    body {
        font-family: 'Inter', sans-serif;
        background-color: #f9fafb;
        color: var(--dark-grey);
        line-height: 1.6;
    }
    
    .bg-primary-green { 
        background-color: var(--primary-green); 
    }
    
    .text-primary-green { 
        color: var(--primary-green); 
    }
    
    .border-primary-green { 
        border-color: var(--primary-green); 
    }
    
    /* Tab Styling */
    .tab-button {
        @apply px-5 py-2.5 rounded-full border transition-all duration-300 font-medium;
    }
    
    .tab-button.active {
        @apply bg-primary-green text-white border-primary-green shadow-md;
    }
    
    .tab-button:not(.active) {
        @apply border-primary-green text-primary-green hover:bg-primary-green hover:text-white hover:shadow-md;
    }
    
    /* Table Container */
    .table-container {
        @apply bg-white rounded-xl shadow-lg overflow-hidden border border-gray-100;
        background: linear-gradient(to bottom, #ffffff, #f9fafb);
    }
    
    /* Table Header */
    .table-header {
        @apply font-semibold text-sm uppercase tracking-wider;
        background: linear-gradient(to right, var(--primary-green), var(--primary-light));
        color: white;
        padding: 1.25rem 1.5rem;
        border-bottom: 2px solid var(--primary-light);
    }
    
    .table-header th {
        @apply px-6 py-4 text-left;
        font-weight: 600;
        letter-spacing: 0.5px;
    }
    
    /* Table Rows */
    .table-row {
        @apply transition-all duration-300 border-b border-gray-100;
        animation: fadeIn 0.5s ease-out;
    }
    
    .table-row:hover {
        @apply bg-blue-50 transform scale-[1.01];
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
    }
    
    .table-row:nth-child(even) {
        background-color: rgba(248, 250, 252, 0.7);
    }
    
    .table-row:nth-child(odd) {
        background-color: #ffffff;
    }
    
    /* Table Cells */
    .table-cell {
        @apply px-6 py-4 text-sm font-medium text-gray-800;
        padding: 1.25rem 1.5rem;
        border-right: 1px solid rgba(226, 232, 240, 0.5);
    }
    
    .table-cell:last-child {
        border-right: none;
    }
    
    /* Status Indicators */
    .status-available {
        @apply inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-800;
    }
    
    .status-unavailable {
        @apply inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-red-100 text-red-800;
    }
    
    /* Action Buttons */
    .action-btn {
        @apply px-4 py-2 rounded-lg text-sm font-semibold transition-all duration-300 transform focus:outline-none focus:ring-2 focus:ring-offset-2;
    }
    
    .edit-btn {
        @apply bg-blue-50 text-blue-700 hover:bg-blue-100 focus:ring-blue-500;
        border: 1px solid rgba(59, 130, 246, 0.3);
    }
    
    .delete-btn {
        @apply bg-red-50 text-red-700 hover:bg-red-100 focus:ring-red-500;
        border: 1px solid rgba(239, 68, 68, 0.3);
    }
    
    /* Add Button */
    .add-button {
        @apply px-5 py-2.5 rounded-full font-semibold transition-all duration-300 transform hover:scale-105 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-green;
        background: linear-gradient(to right, var(--primary-green), var(--primary-light));
        color: white;
        box-shadow: 0 4px 12px rgba(42, 110, 79, 0.2);
    }
    
    .add-button:hover {
        box-shadow: 0 6px 16px rgba(42, 110, 79, 0.3);
    }
    
    /* Animations */
    @keyframes fadeIn {
        from { 
            opacity: 0; 
            transform: translateY(10px); 
        }
        to { 
            opacity: 1; 
            transform: translateY(0); 
        }
    }
    
    @keyframes pulse {
        0% { transform: scale(1); }
        50% { transform: scale(1.02); }
        100% { transform: scale(1); }
    }
    
    .pulse {
        animation: pulse 2s infinite;
    }
    
    /* Mobile Cards */
    @media (max-width: 768px) {
        .table-container table { 
            display: none; 
        }
        
        .mobile-card {
            @apply bg-white rounded-lg shadow-md p-5 mb-4 border border-gray-100;
            animation: fadeIn 0.5s ease-out;
            background: linear-gradient(to bottom, #ffffff, #f9fafb);
        }
        
        .mobile-card:hover {
            @apply transform scale-[1.02];
            box-shadow: 0 6px 16px rgba(0, 0, 0, 0.1);
        }
        
        .mobile-card-header {
            @apply font-bold text-lg text-gray-800 mb-2 pb-2;
            border-bottom: 2px solid var(--primary-light);
            color: var(--primary-green);
        }
        
        .mobile-card-content {
            @apply text-sm text-gray-600 mb-3 flex items-center;
        }
        
        .mobile-card-content i {
            @apply mr-2 text-primary-green w-5;
        }
        
        .mobile-card-actions {
            @apply flex space-x-2 pt-3;
            border-top: 1px solid var(--border-light);
        }
        
        .section-title {
            @apply text-xl font-bold mb-4;
            color: var(--primary-green);
            border-left: 4px solid var(--accent-gold);
            padding-left: 12px;
        }
    }
    
    /* Header styling */
    .admin-header {
        background: linear-gradient(to right, #ffffff, #f8fafc);
        border-bottom: 2px solid var(--primary-light);
        box-shadow: 0 2px 15px rgba(0, 0, 0, 0.05);
    }
    
    /* Section styling */
    .admin-section {
        @apply mb-10 p-6 rounded-xl;
        background: linear-gradient(to bottom, #ffffff, #f9fafb);
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.06);
        border: 1px solid var(--border-light);
    }
    
    /* Custom scrollbar for tables */
    .table-container::-webkit-scrollbar {
        height: 8px;
        width: 8px;
    }
    
    .table-container::-webkit-scrollbar-track {
        @apply bg-gray-100 rounded-full;
    }
    
    .table-container::-webkit-scrollbar-thumb {
        @apply bg-primary-green rounded-full;
    }
    
    /* Hover effects */
    .hover-lift {
        transition: all 0.3s ease;
    }
    
    .hover-lift:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
    }
    
    /* Focus states for accessibility */
    button:focus, input:focus, select:focus, textarea:focus {
        outline: 2px solid var(--primary-light);
        outline-offset: 2px;
    }
</style>
</head>
<body class="bg-white">
<header class="sticky top-0 z-50 bg-white shadow-sm border-b border-gray-100 py-4 px-6 md:px-16 flex items-center justify-between">
    <div class="flex items-center space-x-2">
        <span class="font-bold text-lg text-primary-green">MoF</span>
        <span class="text-sm font-medium text-gray-700 hidden sm:block">Admin Dashboard</span>
    </div>
    <h1 class="text-xl md:text-2xl font-bold text-primary-green text-center flex-grow">Manage Rooms & Users</h1>
</header>

<main class="container mx-auto px-4 md:px-8 py-10">
    <div class="flex space-x-2 mb-6">
        <button id="tab-rooms" class="px-4 py-2 rounded-full border border-primary-green text-primary-green hover:bg-primary-green hover:text-white transition-all duration-300 hover:scale-105">Rooms</button>
        <button id="tab-users" class="px-4 py-2 rounded-full border border-primary-green text-primary-green hover:bg-primary-green hover:text-white transition-all duration-300 hover:scale-105">Users</button>
        <button id="tab-bookings" class="px-4 py-2 rounded-full border border-primary-green text-primary-green hover:bg-primary-green hover:text-white transition-all duration-300 hover:scale-105">Bookings</button>
    </div>

    <section id="section-rooms" class="space-y-6">
        <div class="flex items-center justify-between">
            <h2 class="text-2xl font-semibold text-gray-800">Rooms</h2>
            <button id="add-room" class="bg-primary-green text-white px-4 py-2 rounded-full hover-accent-gold transition-all duration-300 hover:scale-105">Add Room</button>
        </div>
        <div id="rooms-table" class="table-container"></div>
    </section>

    <section id="section-users" class="space-y-6 hidden">
        <div class="flex items-center justify-between">
            <h2 class="text-2xl font-semibold text-gray-800">Users</h2>
            <button id="add-user" class="bg-primary-green text-white px-4 py-2 rounded-full hover-accent-gold transition-all duration-300 hover:scale-105">Add User</button>
        </div>
        <div id="users-table" class="table-container"></div>
    </section>

    <section id="section-bookings" class="space-y-6 hidden">
        <div class="flex items-center justify-between">
            <h2 class="text-2xl font-semibold text-gray-800">Bookings</h2>
        </div>
        <div id="bookings-table" class="table-container"></div>
    </section>
</main>

<script>
    const tabRooms = document.getElementById('tab-rooms');
    const tabUsers = document.getElementById('tab-users');
    const tabBookings = document.getElementById('tab-bookings');
    const sectionRooms = document.getElementById('section-rooms');
    const sectionUsers = document.getElementById('section-users');
    const sectionBookings = document.getElementById('section-bookings');
    const roomsTable = document.getElementById('rooms-table');
    const usersTable = document.getElementById('users-table');
    const bookingsTable = document.getElementById('bookings-table');

    tabRooms.addEventListener('click', () => {
        sectionRooms.classList.remove('hidden');
        sectionUsers.classList.add('hidden');
        sectionBookings.classList.add('hidden');
        tabRooms.classList.add('bg-primary-green', 'text-white');
        tabUsers.classList.remove('bg-primary-green', 'text-white');
        tabBookings.classList.remove('bg-primary-green', 'text-white');
    });
    tabUsers.addEventListener('click', () => {
        sectionUsers.classList.remove('hidden');
        sectionRooms.classList.add('hidden');
        sectionBookings.classList.add('hidden');
        tabUsers.classList.add('bg-primary-green', 'text-white');
        tabRooms.classList.remove('bg-primary-green', 'text-white');
        tabBookings.classList.remove('bg-primary-green', 'text-white');
    });
    tabBookings.addEventListener('click', () => {
        sectionBookings.classList.remove('hidden');
        sectionRooms.classList.add('hidden');
        sectionUsers.classList.add('hidden');
        tabBookings.classList.add('bg-primary-green', 'text-white');
        tabRooms.classList.remove('bg-primary-green', 'text-white');
        tabUsers.classList.remove('bg-primary-green', 'text-white');
        loadBookings(); // Load bookings when tab is clicked
    });

    function renderRooms(rooms) {
        const rows = rooms.map((r, index) => `
            <tr class="table-row ${index % 2 === 0 ? 'bg-gray-50' : 'bg-white'}">
                <td class="table-cell">${r.RoomID}</td>
                <td class="table-cell">${r.RoomName}</td>
                <td class="table-cell">${r.Capacity}</td>
                <td class="table-cell">${r.IsAvailable ? '<span class="text-green-500 font-medium">Yes</span>' : '<span class="text-red-500 font-medium">No</span>'}</td>
                <td class="table-cell space-x-2">
                    <button class="action-btn edit-btn" onclick="editRoom('${r.RoomID}')">Edit</button>
                    <button class="action-btn delete-btn" onclick="deleteRoom('${r.RoomID}')">Delete</button>
                </td>
            </tr>`).join('');
        const mobileCards = rooms.map(r => `
            <div class="mobile-card">
                <div class="mobile-card-header">${r.RoomName}</div>
                <div class="mobile-card-content">ID: ${r.RoomID}</div>
                <div class="mobile-card-content">Capacity: ${r.Capacity}</div>
                <div class="mobile-card-content">Available: ${r.IsAvailable ? '<span class="text-green-500 font-medium">Yes</span>' : '<span class="text-red-500 font-medium">No</span>'}</div>
                <div class="mobile-card-actions">
                    <button class="action-btn edit-btn" onclick="editRoom('${r.RoomID}')">Edit</button>
                    <button class="action-btn delete-btn" onclick="deleteRoom('${r.RoomID}')">Delete</button>
                </div>
            </div>`).join('');
        roomsTable.innerHTML = `
            <table class="min-w-full">
                <thead class="table-header">
                    <tr>
                        <th class="text-left px-6 py-3">Room ID</th>
                        <th class="text-left px-6 py-3">Room Name</th>
                        <th class="text-left px-6 py-3">Capacity</th>
                        <th class="text-left px-6 py-3">Available</th>
                        <th class="text-left px-6 py-3">Actions</th>
                    </tr>
                </thead>
                <tbody>${rows}</tbody>
            </table>
            <div class="sm:hidden">${mobileCards}</div>
        `;
    }

    function renderUsers(users) {
        const rows = users.map((u, index) => `
            <tr class="table-row ${index % 2 === 0 ? 'bg-gray-50' : 'bg-white'}">
                <td class="table-cell">${u.UserID}</td>
                <td class="table-cell">${u.FullName}</td>
                <td class="table-cell">${u.Division}</td>
                <td class="table-cell">${u.Email}</td>
                <td class="table-cell space-x-2">
                    <button class="action-btn edit-btn" onclick="editUser(${u.UserID})">Edit</button>
                    <button class="action-btn delete-btn" onclick="deleteUser(${u.UserID})">Delete</button>
                </td>
            </tr>`).join('');
        const mobileCards = users.map(u => `
            <div class="mobile-card">
                <div class="mobile-card-header">${u.FullName}</div>
                <div class="mobile-card-content">ID: ${u.UserID}</div>
                <div class="mobile-card-content">Division: ${u.Division}</div>
                <div class="mobile-card-content">Email: ${u.Email}</div>
                <div class="mobile-card-actions">
                    <button class="action-btn edit-btn" onclick="editUser(${u.UserID})">Edit</button>
                    <button class="action-btn delete-btn" onclick="deleteUser(${u.UserID})">Delete</button>
                </div>
            </div>`).join('');
        usersTable.innerHTML = `
            <table class="min-w-full">
                <thead class="table-header">
                    <tr>
                        <th class="text-left px-6 py-3">User ID</th>
                        <th class="text-left px-6 py-3">Full Name</th>
                        <th class="text-left px-6 py-3">Division</th>
                        <th class="text-left px-6 py-3">Email</th>
                        <th class="text-left px-6 py-3">Actions</th>
                    </tr>
                </thead>
                <tbody>${rows}</tbody>
            </table>
            <div class="sm:hidden">${mobileCards}</div>
        `;
    }

    function renderBookings(bookings) {
        const rows = bookings.map((b, index) => `
            <tr class="table-row ${index % 2 === 0 ? 'bg-gray-50' : 'bg-white'}">
                <td class="table-cell">${b.BookingID}</td>
                <td class="table-cell">${b.FullName}</td>
                <td class="table-cell">${b.Division}</td>
                <td class="table-cell">${b.MeetingTitle}</td>
                <td class="table-cell">${b.RoomName || b.RoomID}</td>
                <td class="table-cell">${b.AttendeesRange}</td>
                <td class="table-cell">${b.MeetingDate}</td>
                <td class="table-cell">${b.MeetingTime}</td>
                <td class="table-cell">${b.BookingDateTime}</td>
                <td class="table-cell space-x-2">
                    <button class="action-btn delete-btn" onclick="deleteBooking(${b.BookingID})">Delete</button>
                </td>
            </tr>`).join('');
        const mobileCards = bookings.map(b => `
            <div class="mobile-card">
                <div class="mobile-card-header">${b.MeetingTitle}</div>
                <div class="mobile-card-content">Booking ID: ${b.BookingID}</div>
                <div class="mobile-card-content">Booked by: ${b.FullName}</div>
                <div class="mobile-card-content">Division: ${b.Division}</div>
                <div class="mobile-card-content">Room: ${b.RoomName || b.RoomID}</div>
                <div class="mobile-card-content">Attendees: ${b.AttendeesRange}</div>
                <div class="mobile-card-content">Date: ${b.MeetingDate}</div>
                <div class="mobile-card-content">Time: ${b.MeetingTime}</div>
                <div class="mobile-card-content">Booked on: ${b.BookingDateTime}</div>
                <div class="mobile-card-actions">
                    <button class="action-btn delete-btn" onclick="deleteBooking(${b.BookingID})">Delete</button>
                </div>
            </div>`).join('');
        bookingsTable.innerHTML = `
            <table class="min-w-full">
                <thead class="table-header">
                    <tr>
                        <th class="text-left px-6 py-3">Booking ID</th>
                        <th class="text-left px-6 py-3">Booked By</th>
                        <th class="text-left px-6 py-3">Division</th>
                        <th class="text-left px-6 py-3">Meeting Title</th>
                        <th class="text-left px-6 py-3">Room</th>
                        <th class="text-left px-6 py-3">Attendees</th>
                        <th class="text-left px-6 py-3">Date</th>
                        <th class="text-left px-6 py-3">Time</th>
                        <th class="text-left px-6 py-3">Booked On</th>
                        <th class="text-left px-6 py-3">Actions</th>
                    </tr>
                </thead>
                <tbody>${rows}</tbody>
            </table>
            <div class="sm:hidden">${mobileCards}</div>
        `;
    }

    async function loadRooms() {
        const res = await fetch('../admin_rooms.php?action=list');
        const data = await res.json();
        if (data.success) renderRooms(data.rooms);
    }
    async function loadUsers() {
        const res = await fetch('../admin_users.php?action=list');
        const data = await res.json();
        if (data.success) renderUsers(data.users);
    }
    async function loadBookings() {
        const res = await fetch('../admin_bookings.php?action=list');
        const data = await res.json();
        if (data.success) renderBookings(data.bookings);
    }

    // CRUD helpers
    window.editRoom = async function(roomId) {
        const res = await fetch(`../admin_rooms.php?action=get&RoomID=${encodeURIComponent(roomId)}`);
        const data = await res.json();
        if (!data.success) return Swal.fire({
            title: 'Error',
            text: data.message || 'Failed to fetch room',
            icon: 'error',
            customClass: { confirmButton: 'bg-primary-green text-white px-4 py-2 rounded-full' },
            buttonsStyling: false
        });
        const room = data.room;
        const { value: formValues } = await Swal.fire({
            title: 'Edit Room',
            html:
                `<input id="r1" class="swal2-input" placeholder="Room Name" value="${room.RoomName}">` +
                `<input id="r2" type="number" class="swal2-input" placeholder="Capacity" value="${room.Capacity}">` +
                `<select id="r3" class="swal2-input"><option value="1" ${room.IsAvailable ? 'selected' : ''}>Available</option><option value="0" ${!room.IsAvailable ? 'selected' : ''}>Not Available</option></select>`,
            focusConfirm: false,
            showCancelButton: true,
            confirmButtonText: 'Save',
            customClass: { confirmButton: 'bg-primary-green text-white px-4 py-2 rounded-full', cancelButton: 'border border-gray-300 text-gray-700 px-4 py-2 rounded-full' },
            buttonsStyling: false,
            preConfirm: () => ({
                RoomName: document.getElementById('r1').value,
                Capacity: document.getElementById('r2').value,
                IsAvailable: document.getElementById('r3').value
            })
        });
        if (!formValues) return;
        const upd = await fetch('../admin_rooms.php', {
            method: 'POST',
            body: new URLSearchParams({ action: 'update', RoomID: roomId, ...formValues })
        });
        const resp = await upd.json();
        if (resp.success) {
            await loadRooms();
            Swal.fire({
                title: 'Updated',
                text: 'Room updated',
                icon: 'success',
                customClass: { confirmButton: 'bg-primary-green text-white px-4 py-2 rounded-full' },
                buttonsStyling: false
            });
        } else {
            Swal.fire({
                title: 'Error',
                text: resp.message || 'Update failed',
                icon: 'error',
                customClass: { confirmButton: 'bg-primary-green text-white px-4 py-2 rounded-full' },
                buttonsStyling: false
            });
        }
    }

    window.deleteRoom = async function(roomId) {
        const confirm = await Swal.fire({
            title: 'Delete Room?',
            text: roomId,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Delete',
            customClass: { confirmButton: 'bg-red-500 text-white px-4 py-2 rounded-full', cancelButton: 'border border-gray-300 text-gray-700 px-4 py-2 rounded-full' },
            buttonsStyling: false
        });
        if (!confirm.isConfirmed) return;
        const del = await fetch('../admin_rooms.php', {
            method: 'POST',
            body: new URLSearchParams({ action: 'delete', RoomID: roomId })
        });
        const resp = await del.json();
        if (resp.success) {
            await loadRooms();
            Swal.fire({
                title: 'Deleted',
                text: 'Room deleted',
                icon: 'success',
                customClass: { confirmButton: 'bg-primary-green text-white px-4 py-2 rounded-full' },
                buttonsStyling: false
            });
        } else {
            Swal.fire({
                title: 'Error',
                text: resp.message || 'Delete failed',
                icon: 'error',
                customClass: { confirmButton: 'bg-primary-green text-white px-4 py-2 rounded-full' },
                buttonsStyling: false
            });
        }
    }

    document.getElementById('add-room').addEventListener('click', async () => {
        const { value: formValues } = await Swal.fire({
            title: 'Add Room',
            html:
                `<input id="nr0" class="swal2-input" placeholder="Room ID">` +
                `<input id="nr1" class="swal2-input" placeholder="Room Name">` +
                `<input id="nr2" type="number" class="swal2-input" placeholder="Capacity">` +
                `<select id="nr3" class="swal2-input"><option value="1">Available</option><option value="0">Not Available</option></select>`,
            focusConfirm: false,
            showCancelButton: true,
            confirmButtonText: 'Add',
            customClass: { confirmButton: 'bg-primary-green text-white px-4 py-2 rounded-full', cancelButton: 'border border-gray-300 text-gray-700 px-4 py-2 rounded-full' },
            buttonsStyling: false,
            preConfirm: () => ({
                RoomID: document.getElementById('nr0').value,
                RoomName: document.getElementById('nr1').value,
                Capacity: document.getElementById('nr2').value,
                IsAvailable: document.getElementById('nr3').value
            })
        });
        if (!formValues) return;
        const res = await fetch('../admin_rooms.php', {
            method: 'POST',
            body: new URLSearchParams({ action: 'create', ...formValues })
        });
        const data = await res.json();
        if (data.success) {
            await loadRooms();
            Swal.fire({
                title: 'Created',
                text: 'Room added',
                icon: 'success',
                customClass: { confirmButton: 'bg-primary-green text-white px-4 py-2 rounded-full' },
                buttonsStyling: false
            });
        } else {
            Swal.fire({
                title: 'Error',
                text: data.message || 'Create failed',
                icon: 'error',
                customClass: { confirmButton: 'bg-primary-green text-white px-4 py-2 rounded-full' },
                buttonsStyling: false
            });
        }
    });

    window.editUser = async function(userId) {
        const res = await fetch(`../admin_users.php?action=get&UserID=${encodeURIComponent(userId)}`);
        const data = await res.json();
        if (!data.success) return Swal.fire({
            title: 'Error',
            text: data.message || 'Failed to fetch user',
            icon: 'error',
            customClass: { confirmButton: 'bg-primary-green text-white px-4 py-2 rounded-full' },
            buttonsStyling: false
        });
        const u = data.user;
        const { value: formValues } = await Swal.fire({
            title: 'Edit User',
            html:
                `<input id="u1" class="swal2-input" placeholder="Full Name" value="${u.FullName}">` +
                `<input id="u2" class="swal2-input" placeholder="Division" value="${u.Division}">` +
                `<input id="u3" class="swal2-input" placeholder="Email" value="${u.Email}">`,
            focusConfirm: false,
            showCancelButton: true,
            confirmButtonText: 'Save',
            customClass: { confirmButton: 'bg-primary-green text-white px-4 py-2 rounded-full', cancelButton: 'border border-gray-300 text-gray-700 px-4 py-2 rounded-full' },
            buttonsStyling: false,
            preConfirm: () => ({
                FullName: document.getElementById('u1').value,
                Division: document.getElementById('u2').value,
                Email: document.getElementById('u3').value
            })
        });
        if (!formValues) return;
        const upd = await fetch('../admin_users.php', {
            method: 'POST',
            body: new URLSearchParams({ action: 'update', UserID: userId, ...formValues })
        });
        const resp = await upd.json();
        if (resp.success) {
            await loadUsers();
            Swal.fire({
                title: 'Updated',
                text: 'User updated',
                icon: 'success',
                customClass: { confirmButton: 'bg-primary-green text-white px-4 py-2 rounded-full' },
                buttonsStyling: false
            });
        } else {
            Swal.fire({
                title: 'Error',
                text: resp.message || 'Update failed',
                icon: 'error',
                customClass: { confirmButton: 'bg-primary-green text-white px-4 py-2 rounded-full' },
                buttonsStyling: false
            });
        }
    }

    window.deleteUser = async function(userId) {
        const confirm = await Swal.fire({
            title: 'Delete User?',
            text: `ID ${userId}`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Delete',
            customClass: { confirmButton: 'bg-red-500 text-white px-4 py-2 rounded-full', cancelButton: 'border border-gray-300 text-gray-700 px-4 py-2 rounded-full' },
            buttonsStyling: false
        });
        if (!confirm.isConfirmed) return;
        const del = await fetch('../admin_users.php', {
            method: 'POST',
            body: new URLSearchParams({ action: 'delete', UserID: userId })
        });
        const resp = await del.json();
        if (resp.success) {
            await loadUsers();
            Swal.fire({
                title: 'Deleted',
                text: 'User deleted',
                icon: 'success',
                customClass: { confirmButton: 'bg-primary-green text-white px-4 py-2 rounded-full' },
                buttonsStyling: false
            });
        } else {
            Swal.fire({
                title: 'Error',
                text: resp.message || 'Delete failed',
                icon: 'error',
                customClass: { confirmButton: 'bg-primary-green text-white px-4 py-2 rounded-full' },
                buttonsStyling: false
            });
        }
    }

    document.getElementById('add-user').addEventListener('click', async () => {
        const { value: formValues } = await Swal.fire({
            title: 'Add User',
            html:
                `<input id="nu1" class="swal2-input" placeholder="Full Name">` +
                `<input id="nu2" class="swal2-input" placeholder="Division">` +
                `<input id="nu3" class="swal2-input" placeholder="Email">`,
            focusConfirm: false,
            showCancelButton: true,
            confirmButtonText: 'Add',
            customClass: { confirmButton: 'bg-primary-green text-white px-4 py-2 rounded-full', cancelButton: 'border border-gray-300 text-gray-700 px-4 py-2 rounded-full' },
            buttonsStyling: false,
            preConfirm: () => ({
                FullName: document.getElementById('nu1').value,
                Division: document.getElementById('nu2').value,
                Email: document.getElementById('nu3').value
            })
        });
        if (!formValues) return;
        const res = await fetch('../admin_users.php', {
            method: 'POST',
            body: new URLSearchParams({ action: 'create', ...formValues })
        });
        const data = await res.json();
        if (data.success) {
            await loadUsers();
            Swal.fire({
                title: 'Created',
                text: 'User added',
                icon: 'success',
                customClass: { confirmButton: 'bg-primary-green text-white px-4 py-2 rounded-full' },
                buttonsStyling: false
            });
        } else {
            Swal.fire({
                title: 'Error',
                text: data.message || 'Create failed',
                icon: 'error',
                customClass: { confirmButton: 'bg-primary-green text-white px-4 py-2 rounded-full' },
                buttonsStyling: false
            });
        }
    });

    window.deleteBooking = async function(bookingId) {
        const confirm = await Swal.fire({
            title: 'Delete Booking?',
            text: `Booking ID: ${bookingId}`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Delete',
            customClass: { confirmButton: 'bg-red-500 text-white px-4 py-2 rounded-full', cancelButton: 'border border-gray-300 text-gray-700 px-4 py-2 rounded-full' },
            buttonsStyling: false
        });
        if (!confirm.isConfirmed) return;
        const del = await fetch('../admin_bookings.php', {
            method: 'POST',
            body: new URLSearchParams({ action: 'delete', BookingID: bookingId })
        });
        const resp = await del.json();
        if (resp.success) {
            await loadBookings();
            Swal.fire({
                title: 'Deleted',
                text: 'Booking deleted',
                icon: 'success',
                customClass: { confirmButton: 'bg-primary-green text-white px-4 py-2 rounded-full' },
                buttonsStyling: false
            });
        } else {
            Swal.fire({
                title: 'Error',
                text: resp.message || 'Delete failed',
                icon: 'error',
                customClass: { confirmButton: 'bg-primary-green text-white px-4 py-2 rounded-full' },
                buttonsStyling: false
            });
        }
    }

    // Initial load
    loadRooms();
    loadUsers();
</script>
</body>
</html>