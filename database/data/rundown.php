<?php

/*
 * Rundown kasar Campus Expo 2027 (dokumen "RUNDOWN KASAR CAMPUS EXPO 2027").
 * Hari 1: talkshow per kelas. Hari 2: hari H dengan sharing session, parade kampus, dan booth.
 * Tanggal dan jam masih bisa berubah; panitia mengubahnya lewat panel admin (menu Jadwal).
 *
 * tanggal => [[mulai, selesai, kegiatan, acara utama?, keterangan], ...]
 */

return [
    '2027-01-13' => [
        ['07:45', '08:05', 'Registrasi & Mobilisasi Peserta', false, null],
        ['08:05', '08:10', 'Pembukaan oleh MC', false, null],
        ['08:10', '08:15', 'Menyanyikan Lagu Indonesia Raya', false, null],
        ['08:15', '08:20', 'Sambutan Ketua Pelaksana Campus Expo 2027', false, null],
        ['08:25', '08:30', 'Sambutan Kepala Sekolah/Perwakilan Guru', false, null],
        ['08:30', '08:40', 'Ice Breaking', false, null],
        ['08:40', '08:45', 'Pembacaan CV Moderator Sesi 1 (Kelas 11)', false, null],
        ['08:45', '08:50', 'Pembacaan CV Pembicara Sesi 1 (Kelas 11)', false, null],
        ['08:50', '09:50', 'Talkshow Future Horizon Sesi 1 (Kelas 11)', true, 'Talkshow inspiratif bersama alumni SMAN 1 Kandanghaur untuk kelas 11.'],
        ['09:50', '09:55', 'Penyerahan Penghargaan kepada Moderator & Pembicara Sesi 1', false, null],
        ['09:55', '10:00', 'Dokumentasi Bersama Kelas 11', false, null],
        ['10:00', '10:05', 'Penutup oleh MC', false, null],
        ['10:05', '10:25', 'Mobilisasi Kelas 10 Menuju Aula', false, null],
        ['10:25', '10:30', 'Pembukaan oleh MC', false, null],
        ['10:30', '10:35', 'Pembacaan CV Moderator Sesi 2 (Kelas 10)', false, null],
        ['10:35', '10:40', 'Pembacaan CV Pembicara Sesi 2 (Kelas 10)', false, null],
        ['10:40', '11:40', 'Talkshow Future Horizon Sesi 2 (Kelas 10)', true, 'Talkshow inspiratif bersama alumni SMAN 1 Kandanghaur untuk kelas 10.'],
        ['11:40', '11:45', 'Penyerahan Sertifikat kepada Moderator & Pembicara Sesi 2', false, null],
        ['11:45', '11:50', 'Dokumentasi Bersama Kelas 10', false, null],
        ['11:50', '11:55', 'Penutupan oleh MC', false, null],
    ],

    '2027-01-14' => [
        ['07:15', '07:35', 'Mobilisasi Peserta', false, null],
        ['07:35', '08:00', 'Registrasi Peserta', false, null],
        ['08:00', '08:05', 'Pembukaan oleh MC', false, null],
        ['08:05', '08:20', 'Opening Ceremony', false, null],
        ['08:20', '08:25', 'Pembacaan SOP dan Tata Tertib Peserta Campus Expo 2027', false, null],
        ['08:25', '08:30', 'Menyanyikan Lagu Indonesia Raya', false, null],
        ['08:30', '08:35', 'Sambutan Ketua Pelaksana', false, null],
        ['08:35', '08:40', 'Sambutan Ketua IKA SMAN 1 Kandanghaur', false, null],
        ['08:40', '08:45', 'Sambutan Kepala Sekolah SMAN 1 Kandanghaur', false, null],
        ['08:45', '08:50', 'Ice Breaking', false, null],
        ['08:50', '09:10', 'Pembagian Reward Try Out', false, null],
        ['09:10', '09:15', 'Pembacaan CV Moderator', false, null],
        ['09:15', '09:20', 'Pembacaan CV Narasumber', false, null],
        ['09:20', '10:50', 'Sharing Session: Campscape Talks', true, 'Ngobrol bareng alumni SMAN 1 Kandanghaur yang menginspirasi.'],
        ['10:50', '12:20', 'Parade Kampus', true, null],
        ['12:20', '13:00', 'ISHOMA', false, 'Istirahat, salat, dan makan.'],
        ['13:00', '14:30', 'Kunjungan Booth: Campscape Booth', true, 'Kunjungi booth kampus, ikut games, dan bawa pulang hadiah.'],
        ['14:30', '15:45', 'Closing Ceremony & Penampilan Penutup', false, null],
        ['15:45', '15:55', 'Dokumentasi', false, null],
        ['15:55', '16:00', 'Penutupan oleh MC', false, null],
    ],
];
