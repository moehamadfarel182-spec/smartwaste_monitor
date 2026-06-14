import React, { useEffect, useState } from 'react';
import { createRoot } from 'react-dom/client';
import axios from 'axios';
import './style.css';

const API = 'http://localhost/smartwaste_monitor/api/monitoring';
const UPLOAD_URL = 'http://localhost/smartwaste_monitor/uploads/';

function App() {
  const [data, setData] = useState([]);
  const [form, setForm] = useState({
    user_id: 1,
    lokasi_tempat_sampah: '',
    waktu_monitoring: '',
    volume_sampah: '',
    deskripsi: ''
  });

  const load = () => {
    axios.get(API).then(res => setData(res.data));
  };

  useEffect(() => {
    load();
  }, []);

  const submit = async (e) => {
    e.preventDefault();
    await axios.post(API, form);
    setForm({
      user_id: 1,
      lokasi_tempat_sampah: '',
      waktu_monitoring: '',
      volume_sampah: '',
      deskripsi: ''
    });
    load();
  };

  const hapus = async (id) => {
    if (confirm('Hapus data ini?')) {
      await axios.delete(`${API}/${id}`);
      load();
    }
  };

  return (
    <div>
      <header>
        <h1>♻ SmartWaste Monitor React</h1>
        <p>Frontend React terhubung REST API PHP</p>
      </header>

      <main>
        <section className="card">
          <h2>Tambah Data via API</h2>

          <form onSubmit={submit}>
            <input
              type="text"
              placeholder="Lokasi"
              value={form.lokasi_tempat_sampah}
              onChange={e => setForm({ ...form, lokasi_tempat_sampah: e.target.value })}
              required
            />

            <input
              type="datetime-local"
              value={form.waktu_monitoring}
              onChange={e => setForm({ ...form, waktu_monitoring: e.target.value })}
              required
            />

            <input
              type="number"
              placeholder="Volume %"
              value={form.volume_sampah}
              onChange={e => setForm({ ...form, volume_sampah: e.target.value })}
              required
            />

            <textarea
              placeholder="Deskripsi"
              value={form.deskripsi}
              onChange={e => setForm({ ...form, deskripsi: e.target.value })}
              required
            />

            <button type="submit">Simpan API</button>
          </form>
        </section>

        <section className="card">
          <h2>Data Monitoring dari API</h2>

          {data.map(item => (
            <div className="item" key={item.id}>
              <h3>{item.lokasi_tempat_sampah}</h3>
              <p>{item.waktu_monitoring}</p>
              <strong>{item.volume_sampah}% - {item.status_kondisi}</strong>
              <p>{item.deskripsi}</p>

              {item.foto_bukti && (
                <img
                  src={`${UPLOAD_URL}${item.foto_bukti}`}
                  alt="Foto Bukti"
                  style={{
                    width: '220px',
                    borderRadius: '12px',
                    marginTop: '10px',
                    marginBottom: '10px',
                    display: 'block'
                  }}
                />
              )}

              <button onClick={() => hapus(item.id)}>Hapus</button>
            </div>
          ))}
        </section>
      </main>
    </div>
  );
}

createRoot(document.getElementById('root')).render(<App />);