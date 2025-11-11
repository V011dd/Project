import { StrictMode } from 'react'
import { createRoot } from 'react-dom/client'
import './index.css'
import App from './App.jsx'

let nomorAntrian = 1;
const daftarAntrian = [];

document.getElementById('queueForm').addEventListener('submit', (e) => {
  e.preventDefault();

  const nama = document.getElementById('nama').value.trim();
  const resep = document.getElementById('resep').value.trim();
  const layanan = document.getElementById('layanan').value;

  // Buat data antrian
  const antrian = {
    no: nomorAntrian++,
    nama,
    resep,
    layanan,
    waktu: new Date().toLocaleTimeString()
  };

  daftarAntrian.push(antrian);
  tampilkanTiket(antrian);
  renderDaftarAntrian();
  e.target.reset();
});

function tampilkanTiket(antrian) {
  const ticketDiv = document.getElementById('ticket');
  ticketDiv.classList.remove('hidden');
  document.getElementById('noAntrian').textContent = `A-${String(antrian.no).padStart(3, '0')}`;
  document.getElementById('infoNama').textContent = `${antrian.nama} • ${antrian.layanan}`;
}

function renderDaftarAntrian() {
  const daftarUl = document.getElementById('daftarAntrian');
  daftarUl.innerHTML = '';

  daftarAntrian.forEach(item => {
    const li = document.createElement('li');
    li.className = "p-3 hover:bg-gray-50 transition flex justify-between";
    li.innerHTML = `
      <span>${item.no}. ${item.nama} (${item.layanan})</span>
      <span class="text-sm text-gray-500">${item.waktu}</span>
    `;
    daftarUl.appendChild(li);
  });
}
