-- Hanya membaca. Mendaftar checklist yang dibuat pukul 00:00-06:59 WIB untuk tanggal sehari sebelumnya.
-- Sebelum tanggal LKS mengikuti WIB, "hari ini" pada jam tersebut masih menunjuk ke kemarin, sehingga
-- amalan pagi dapat tersimpan di tanggal yang salah. Baris yang muncul belum tentu salah: tanyakan dulu
-- kepada peserta, lalu koreksi lewat menu Admin agar tercatat di audit log.
--
-- Di server, dari folder aplikasi:
--   docker compose -p mt-lks exec -T postgres sh -c 'psql -U "$POSTGRES_USER" -d "$POSTGRES_DB"' < scripts/cek-catatan-dini-hari.sql
BEGIN TRANSACTION READ ONLY;

SELECT p.name AS periode,
       s.department_name_snapshot AS brand,
       s.participant_name_snapshot AS peserta,
       a.activity_name_snapshot AS aktivitas,
       c.checklist_date AS tercatat_untuk,
       to_char(c.created_at AT TIME ZONE 'Asia/Jakarta', 'YYYY-MM-DD HH24:MI') AS diisi_wib,
       (c.created_at AT TIME ZONE 'Asia/Jakarta')::date AS kemungkinan_tanggal
FROM lks_checklists c
JOIN period_participant_snapshots s ON s.id = c.period_participant_id
JOIN lks_periods p ON p.id = s.period_id
JOIN period_activities a ON a.id = c.period_activity_id
WHERE p.status = 'active'
  AND c.is_completed
  AND c.recorded_by_user_id = s.user_id
  AND (c.created_at AT TIME ZONE 'Asia/Jakarta')::time < TIME '07:00'
  AND c.checklist_date = (c.created_at AT TIME ZONE 'Asia/Jakarta')::date - 1
ORDER BY s.participant_name_snapshot, c.created_at;

ROLLBACK;
