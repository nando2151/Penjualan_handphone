<!DOCTYPE html>
<html>
<head>
	<title>Cetak</title>
</head>
<body onload="javascript:window.print()">

	<center>
		<td><img src="img/logo.png" style="width: 100px;"></td>
<table style="text-align: center;">
	<tr>
		<td style="font-family: sans-serif;text-align: center;">
			<div style="text-align: center;">
				<h2>Laporan Harian penjualan</h2>
			</div>
		</td>
<hr style="text-align: center;">
	</tr>
</table>
	</center>
	<br>
	<table cellspacing="0" width="100%" border="1">
    <tr>
                          <th>kode_pesanan</th>
                          <th>Nama</th>
                          <th>Handphone</th>
                          <th>Harga</th>
                          <th>Alamat</th>
                          <th>Nomor</th>
                          <th>Email</th>
                          <!-- <th>Bukti Transfer</th> -->
                          <th>Tanggal Pesan</th>
                        </tr>
                      </thead>
                      <tbody>
                      @foreach ($data as $query)
                        <tr>
                            <td>{{$query->kode_pesanan}}</td>
                            <td>{{$query->nama}}</td>
                            <td>{{$query->nama_hp}}</td>
                            <td>{{$query->harga}}</td>
                            <td>{{$query->alamat}}</td>
                            <td>{{$query->nomor}}</td>
                            <td>{{$query->email}}</td>
                            <td>{{$query->tanggal_pesan}}</td>
                        </tr>
                        @endforeach
                      </tbody>
                    </table>
</body>
</html>