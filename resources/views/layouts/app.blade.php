<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>To-Do List UTS</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        /* Mengatur desain dasar halaman */
        * { box-sizing: border-box; }
        body { font-family: 'Poppins', sans-serif; max-width: 850px; margin: 40px auto; padding: 20px; background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%); color: #2c3e50; min-height: 100vh; }
        h1 { color: #1a252f; font-weight: 600; text-align: center; margin-bottom: 30px; text-shadow: 1px 1px 2px rgba(0,0,0,0.05); }
        .nav-links { text-align: center; margin-bottom: 30px; }
        a.link-nav { text-decoration: none; color: #3498db; font-weight: 600; margin: 0 10px; transition: color 0.3s ease; }
        a.link-nav:hover { color: #2980b9; }
        .card { background: rgba(255, 255, 255, 0.95); padding: 25px; border-radius: 12px; box-shadow: 0 8px 20px rgba(0,0,0,0.08); margin-bottom: 25px; transition: transform 0.3s ease; }
        .card:hover { transform: translateY(-3px); box-shadow: 0 12px 25px rgba(0,0,0,0.12); }
        
        /* Mengatur gaya input form */
        input[type="text"], input[type="date"], textarea { width: 100%; padding: 12px; border: 1px solid #dfe6e9; border-radius: 8px; margin-bottom: 15px; font-family: 'Poppins', sans-serif; transition: border 0.3s ease; }
        input:focus, textarea:focus { border-color: #3498db; outline: none; box-shadow: 0 0 5px rgba(52,152,219,0.3); }
        textarea { resize: vertical; min-height: 80px; }
        
        /* Mengatur gaya tombol utama */
        button, a.btn { padding: 10px 20px; color: white; border: none; border-radius: 8px; cursor: pointer; text-decoration: none; font-size: 14px; font-weight: 600; display: inline-block; transition: all 0.3s ease; }
        button { background: #2ecc71; width: 100%; }
        button:hover { background: #27ae60; }
        
        /* Menyamakan ukuran dan perataan tombol Selesai, Edit, dan Hapus */
        button.btn-action, a.btn-action { padding: 8px 15px; font-size: 13px; height: 35px; width: auto; display: inline-flex; align-items: center; justify-content: center; box-sizing: border-box; }
        .action-group { display: flex; gap: 8px; align-items: center; }
        .action-group form { margin: 0; display: flex; box-shadow: none; padding: 0; background: transparent; }
        
        /* Warna khusus tombol aksi */
        a.btn-edit { background: #f39c12; }
        a.btn-edit:hover { background: #d68910; }
        button.btn-hapus { background: #e74c3c; }
        button.btn-hapus:hover { background: #c0392b; }
        
        /* Mengatur gaya daftar tugas */
        ul { list-style: none; padding: 0; }
        li { background: white; margin-bottom: 15px; padding: 20px; border-radius: 12px; box-shadow: 0 4px 10px rgba(0,0,0,0.05); display: flex; justify-content: space-between; align-items: center; transition: all 0.3s ease; }
        li:hover { transform: scale(1.01); border-left: 5px solid #3498db; }
        .task-info h3 { margin: 0 0 5px 0; font-size: 16px; color: #2c3e50; }
        .task-info p { margin: 0; font-size: 13px; color: #7f8c8d; }
        .task-meta { font-size: 12px; color: #e67e22; font-weight: 600; margin-top: 8px; display: block; }
        
        /* Mengatur gaya tabel */
        table { width: 100%; border-collapse: hidden; background: white; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 10px rgba(0,0,0,0.05); margin-top: 15px; }
        th, td { padding: 15px; border-bottom: 1px solid #ecf0f1; text-align: left; }
        th { background-color: #34495e; color: white; font-weight: 600; }
        
        /* Mengatur gaya notifikasi dan state kosong */
        .alert { padding: 15px; background-color: #d4edda; color: #155724; border-radius: 8px; margin-bottom: 20px; border-left: 5px solid #28a745; }
        .empty-state { text-align: center; color: #95a5a6; font-style: italic; margin-top: 30px; padding: 30px; background: white; border-radius: 12px; }
    </style>
</head>
<body>
    @if(session('success'))
        <div class="alert">{{ session('success') }}</div>
    @endif

    @yield('content')
</body>
</html>