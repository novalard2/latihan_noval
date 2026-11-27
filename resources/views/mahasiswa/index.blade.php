{{-- latihan tanggal 20/november/2026 --}}
{{-- <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Data Mahasiswa</title>
</head>
<body>
    <h2>DATA MAHASISWA</h2>

    <table border="1" cellpadding="10" cellspacing="0">

        <tr>
            <th>No</th>
            <th>NIM</th>
            <th>Nama</th>
            <th>Program Studi</th>
        </tr>

        @foreach ($mahasiswa as $mhs)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $mhs->nim }}</td>
            <td>{{ $mhs->nama }}</td>
            <td>{{ $mhs->prodi }}</td>
        </tr>
        @endforeach

    </table>
</body>
</html> --}}

{{-- latihan tanggal 27/november/2026 --}}
<!DOCTYPE html>
<html>
    <head>
        <title>Data Mahasiswa</title>
    </head>
    <style>
            body {
                font-family: Arial, sans-serif;
                margin: 24px;
                color: #1e293b;
            }

            table {
                border-collapse: collapse;
                width: 100%;
                max-width: 820px;
            }

            th, td {
                border: 1px solid #cbd5e1;
                padding: 10px 12px;
                text-align: left;
            }

            th {
                background-color: #f1f5f9;
            }

            /* Wrapper pagination sejajar lebar tabel */
            .pagination-wrapper {
                margin-top: 16px;
                max-width: 820px;
            }

            .pagination-wrapper nav {
                display: flex;
                flex-direction: column;
                gap: 12px;
            }

            /* Baris atas: kiri "Showing ..." & kanan "Previous | Next" */
            .pagination-wrapper nav > div:first-child {
                display: flex;
                justify-content: space-between;
                align-items: center;
                gap: 12px;
                order: 1;
            }

            /* Baris bawah: tombol nomor 1 2 3 di tengah */
            .pagination-wrapper nav > div:last-child {
                display: flex;
                justify-content: center;
                align-items: center;
                order: 2;
            }

            .pagination-wrapper nav > div:last-child > div:first-child {
                display: none;
            }

            .pagination-wrapper svg {
                width: 15px;
                height: 15px;
                display: inline-block;
                vertical-align: middle;
            }

            .pagination-wrapper p {
                margin: 0;
                font-size: 13.5px;
                color: #475569;
                line-height: 1.4;
            }

            .pagination-wrapper span.relative.z-0.inline-flex {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                gap: 6px;
            }

            .pagination-wrapper a,
            .pagination-wrapper span[aria-current="page"] > span,
            .pagination-wrapper span[aria-disabled="true"] > span {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                min-width: 36px;
                height: 36px;
                padding: 0 11px;
                border: 1px solid #cbd5e1;
                border-radius: 6px;
                text-decoration: none;
                font-size: 14px;
                line-height: 1;
                color: #1e293b;
                background-color: #ffffff;
                box-sizing: border-box;
                vertical-align: middle;
            }

            .pagination-wrapper a:hover {
                background-color: #f1f5f9;
                border-color: #94a3b8;
            }

            .pagination-wrapper span[aria-current="page"] > span {
                background-color: #2563eb;
                border-color: #2563eb;
                color: #ffffff;
                font-weight: 600;
            }

            .pagination-wrapper span[aria-disabled="true"] > span {
                color: #94a3b8;
                background-color: #f8fafc;
                cursor: not-allowed;
            }
        </style>
    <body>
        <h2>DATA MAHASISWA</h2>

        <table border="1" cellpadding="10" cellspacing="0">
            <tr>
                <th>NIM</th>
                <th>Nama</th>
                <th>Email</th>
                <th>Program Studi</th>
            </tr>

            @foreach ($mahasiswa as $mhs)
            <tr>
                <td>{{ $mhs->nim }}</td>
                <td>{{ $mhs->nama }}</td>
                <td>{{ $mhs->email }}</td>
                <td>{{ $mhs->prodi }}</td>
            </tr>
            @endforeach

        </table>
        <div class="pagination-wrapper">
            {{ $mahasiswa->links() }}
        </div>

    </body>
</html>