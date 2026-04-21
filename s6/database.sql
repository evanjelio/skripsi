CREATE TABLE `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('Admin','Operator','Mahasiswa') NOT NULL,
  PRIMARY KEY (`id`)
);

CREATE TABLE `mahasiswa` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) DEFAULT NULL,
  `nim` varchar(20) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `jurusan` varchar(50) NOT NULL,
  `tipe` enum('Asrama','Outsider','Tidak Mendaftar Makan') NOT NULL,
  `tanggal_daftar` date NOT NULL,
  PRIMARY KEY (`id`)
);

-- Insert Data Dummy (Password sengaja dibuat plain text untuk testing)
INSERT INTO `users` (`id`, `username`, `password`, `role`) VALUES
(1, 'admin', 'admin123', 'Admin'),
(2, 'operator', 'op123', 'Operator'),
(3, '2021001', 'mhs123', 'Mahasiswa'),
(4, '2021002', 'mhs123', 'Mahasiswa'),
(5, '2021003', 'mhs123', 'Mahasiswa');

INSERT INTO `mahasiswa` (`id`, `user_id`, `nim`, `nama`, `email`, `jurusan`, `tipe`, `tanggal_daftar`) VALUES
(1, 3, '2021001', 'Ahmad Fauzi', 'ahmad.fauzi@univ.ac.id', 'Teknik Informatika', 'Asrama', '2026-03-01'),
(2, 4, '2021002', 'Siti Nurhaliza', 'siti.nur@univ.ac.id', 'Sistem Informasi', 'Outsider', '2026-03-01'),
(3, 5, '2021003', 'Budi Santoso', 'budi.santoso@univ.ac.id', 'Teknik Elektro', 'Tidak Mendaftar Makan', '2026-03-01');