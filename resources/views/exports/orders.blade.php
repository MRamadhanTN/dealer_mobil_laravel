<table>
    <thead>
    <tr>
        <th width="120px">Kode Transaksi</th>
        <th width="120px">Nama Pembeli</th>
        <th width="120px">Email Pembeli</th>
        <th width="120px">KTP Pembeli</th>
        <th width="130px">Alamat Pembeli</th>
        <th width="120px">Telepon Pembeli</th>

        <th width="100px">Kode Mobil</th>
        <th width="100px">Merek Mobil</th>
        <th width="100px">Type Mobil</th>
        <th width="100px">Warna Mobil</th>
        <th width="100px">Harga Mobil</th>

        <th width="130px">Type Pembayaran</th>
        <th width="170px">Total Pembayaran / DP</th>
        <th width="130px">Tanggal Bayar</th>
    </tr>
    </thead>
    <tbody>
    @foreach($data as $item)
        <tr>
            <td>{{ $item->kode_transaksi }}</td>
            <td>{{ $item->pembeli->ktp }}</td>
            <td>{{ $item->pembeli->nama }}</td>
            <td>{{ $item->pembeli->email }}</td>
            <td>{{ $item->pembeli->alamat }}</td>
            <td>{{ $item->pembeli->telp }}</td>

            <td>{{ $item->kode_mobil }}</td>
            <td>{{ $item->mobil->merk }}</td>
            <td>{{ $item->mobil->type }}</td>
            <td>{{ $item->mobil->warna }}</td>
            <td>{{ $item->total_harga }}</td>

            <td>{{ $item->type_pembayaran }}</td>
            <td>{{ $item->total_pembayaran }}</td>
            <td>{{ $item->created_at->format('d-m-Y') }}</td>
        </tr>
    @endforeach
    </tbody>
</table>
