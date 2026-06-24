<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Service</title>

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

    <h2>Laporan Data Service</h2>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Gambar</th>
                <th>Nama Service</th>
                <th>Deskripsi</th>
            </tr>
        </thead>

        <tbody>
            @foreach($services as $service)
            <tr>
                <td>{{ $loop->iteration }}</td>

                <td>
                    @if($service->image)
                        <img src="{{ public_path('storage/'.$service->image) }}">
                    @endif
                </td>

                <td>{{ $service->title }}</td>

                <td>
                    {{ Str::limit($service->description, 100) }}
                </td>
            </tr>
            @endforeach
        </tbody>

    </table>

</body>
</html>