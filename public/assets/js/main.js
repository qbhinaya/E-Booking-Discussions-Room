/* ==========================================================================
   SISTEM PEMESANAN RUANG DISKUSI MAHASISWA
   JavaScript Utama (UI Interactions & AJAX Availability Check)
   ========================================================================== */

document.addEventListener('DOMContentLoaded', function () {
  const hamburgerBtn = document.getElementById('hamburgerBtn');
  const navLinks = document.getElementById('navLinks');

  if (hamburgerBtn && navLinks) {
    hamburgerBtn.addEventListener('click', function () {
      hamburgerBtn.classList.toggle('active');
      navLinks.classList.toggle('active');
    });

    navLinks.querySelectorAll('a').forEach(function (link) {
      link.addEventListener('click', function () {
        hamburgerBtn.classList.remove('active');
        navLinks.classList.remove('active');
      });
    });
  }

  document.querySelectorAll('.toast-container .toast').forEach(function (toast) {
    setTimeout(function () {
      toast.remove();
    }, 4500);
  });
});

function openModal(modalId) {
  const modal = document.getElementById(modalId);
  if (modal) {
    modal.classList.add('show');
  }
}

function closeModal(modalId) {
  const modal = document.getElementById(modalId);
  if (modal) {
    modal.classList.remove('show');
  }
}

function showNotification(message, type) {
  type = type || 'success';

  let container = document.getElementById('clientToastContainer');
  if (!container) {
    container = document.createElement('div');
    container.id = 'clientToastContainer';
    container.className = 'toast-container';
    document.body.appendChild(container);
  }

  const toast = document.createElement('div');
  toast.className = 'toast toast-' + type;
  toast.innerText = message;
  container.appendChild(toast);

  setTimeout(function () {
    toast.remove();
  }, 3500);
}

function showToast(message, type) {
  showNotification(message, type);
}

async function checkAvailability(payload) {
  const baseUrl = document.body.dataset.availabilityUrl;

  const params = new URLSearchParams({
    room_id: payload.roomId,
    tanggal: payload.tanggal,
    jam_mulai: payload.jamMulai,
    jam_selesai: payload.jamSelesai,
  });

  const response = await fetch(baseUrl + '?' + params.toString(), {
    headers: {
      Accept: 'application/json',
    },
  });

  if (!response.ok) {
    throw new Error('Gagal memeriksa ketersediaan ruangan.');
  }

  return response.json();
}
