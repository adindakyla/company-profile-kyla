<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Artikel</title>

    <style>
        body{
            font-family: sans-serif;
        }

        h2{
            text-align:center;
            margin-bottom:20px;
        }

        table{
            width:100%;
            border-collapse:collapse;
        }

        table, th, td{
            border:1px solid #000;
        }

        th, td{
            padding:8px;
            text-align:left;
        }

        th{
            background:#f2f2f2;
        }

        img{
            width:80px;
            height:auto;
        }
    </style>
</head>
<body>

    <h2>Laporan Data Artikel</h2>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Gambar</th>
                <th>Judul</th>
                <th>Kategori</th>
                <th>Status</th>
                <th>Deskripsi</th>
            </tr>
        </thead>

        <tbody>
            @foreach($artikels as $artikel)
            <tr>
                <td>{{ $loop->iteration }}</td>

                <td>
                    @if($artikel->image)
                        <img src="{{ public_path('storage/'.$artikel->image) }}">
                    @endif
                </td>

                <td>{{ $artikel->title }}</td>
                <td>{{ $artikel->categori }}</td>
                <td>{{ $artikel->status }}</td>



                <td>
                    {{ Str::limit($artikel->description, 100) }}
                </td>
            </tr>
            @endforeach
        </tbody>

    </table>

</body>
</html>