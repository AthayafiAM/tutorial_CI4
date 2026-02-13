<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Mahasiswa</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            background-color: #f5f7fa;
            min-height: 100vh;
            padding: 40px 20px;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            background: white;
            border-radius: 2px;
            padding: 40px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        }
        
        h1 {
            color: #2c3e50;
            margin-bottom: 10px;
            font-size: 1.8em;
            font-weight: 600;
            border-bottom: 2px solid #2c3e50;
            padding-bottom: 15px;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 30px;
            border: 1px solid #e1e4e8;
        }
        
        th {
            background-color: #2c3e50;
            color: white;
            padding: 12px 16px;
            text-align: left;
            font-weight: 500;
            font-size: 0.875em;
            border-bottom: 2px solid #1a252f;
        }
        
        td {
            padding: 12px 16px;
            border-bottom: 1px solid #e1e4e8;
            color: #24292e;
            font-size: 0.9em;
        }
        
        tbody tr:hover {
            background-color: #f6f8fa;
        }
        
        tbody tr:last-child td {
            border-bottom: none;
        }
        
        .total-info {
            margin-top: 25px;
            padding: 12px 16px;
            background-color: #f6f8fa;
            border-left: 3px solid #2c3e50;
            font-size: 0.95em;
            color: #586069;
        }
        
        .total-info strong {
            color: #24292e;
        }
        
        @media (max-width: 768px) {
            .container {
                padding: 20px;
            }
            
            table {
                font-size: 0.85em;
            }
            
            th, td {
                padding: 8px 10px;
            }
            
            h1 {
                font-size: 1.5em;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Data Mahasiswa</h1>
        
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>NIM</th>
                    <th>Nama</th>
                    <th>Jurusan</th>
                    <th>Semester</th>
                </tr>
            </thead>
            <tbody>
                <?php $no = 1; ?>
                <?php foreach ($mahasiswa as $mhs): ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td><?= $mhs['nim']; ?></td>
                    <td><?= $mhs['nama']; ?></td>
                    <td><?= $mhs['jurusan']; ?></td>
                    <td><?= $mhs['semester']; ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        
        <div class="total:</strong> <?= count($mahasiswa); ?> mahasiswa terdaftar
            <strong>Total Mahasiswa:</strong> <?= count($mahasiswa); ?> orang
        </div>
    </div>
</body>
</html>