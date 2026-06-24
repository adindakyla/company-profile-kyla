<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Team</title>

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

    <h2>Laporan Data Team</h2>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Gambar</th>
                <th>Nama</th>
                <th>Jabatan</th>
                <th>Deskripsi</th>
            </tr>
        </thead>

        <tbody>
            @foreach($teams as $team)
            <tr>
                <td>{{ $loop->iteration }}</td>

                <td>
                    @if($team->image)
                        <img src="{{ public_path('storage/'.$team->image) }}">
                    @endif
                </td>
                <td>{{ $team->name }}</td>
                <td>{{ $team->title }}</td>

                <td>
                    {{ Str::limit($team->description, 100) }}
                </td>
            </tr>
            @endforeach
        </tbody>

    </table>

</body>
</html>