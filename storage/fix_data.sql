UPDATE users SET email='rasya@gmail.com' WHERE email='rasya@gmailcom';
DELETE a FROM applicants a JOIN applicants b ON a.email=b.email AND a.id<b.id AND a.status='Menunggu' AND b.status='Diterima';
DELETE FROM applicants WHERE nama='Contoh Pendaftar' AND nomor_hp='081234567890' AND status='Menunggu' AND user_id IS NULL;
UPDATE applicants a JOIN users u ON u.email=a.email SET a.user_id=u.id WHERE a.user_id IS NULL;
UPDATE applicants SET user_id=4 WHERE id=4 AND user_id IS NULL AND nama='Raka Aditama' AND EXISTS (SELECT 1 FROM (SELECT id FROM users WHERE id=4) x);
UPDATE users SET name='Raka Aditama' WHERE id=4 AND name='Raka Asitama';
UPDATE users u JOIN applicants a ON a.user_id=u.id SET u.role='pengemudi', u.nip=a.nip WHERE a.status='Diterima' AND a.nip IS NOT NULL AND u.role='user' AND u.nip IS NULL;
UPDATE users SET role='user' WHERE id=7 AND role='pengemudi' AND nip IS NULL;
