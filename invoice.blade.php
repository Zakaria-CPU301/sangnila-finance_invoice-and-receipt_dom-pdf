<!DOCTYPE html>
<html lang="en">
	<head>
		<meta charset="UTF-8">
		<meta name="viewport" content="width=device-width, initial-scale=1.0">
		<meta http-equiv="X-UA-Compatible" content="ie=edge">
		<title>Invoice</title>
		<style>
            @font-face {
                font-family: 'Poppins';
                src: url("{{ storage_path('fonts/Poppins-Light.ttf') }}") format('truetype');
                font-weight: 300;
                font-style: normal;
            }

            @font-face {
                font-family: 'Poppins';
                src: url("{{ storage_path('fonts/Poppins-Regular.ttf') }}") format('truetype');
                font-weight: 400;
                font-style: normal;
            }

            @font-face {
                font-family: 'Poppins';
                src: url("{{ storage_path('fonts/Poppins-SemiBold.ttf') }}") format('truetype');
                font-weight: 500;
                font-style: normal;
            }

            @font-face {
                font-family: 'Poppins';
                src: url("{{ storage_path('fonts/Poppins-Bold.ttf') }}") format('truetype');
                font-weight: 700;
                font-style: normal;
            }

            @font-face {
                font-family: 'Poppins';
                src: url("{{ storage_path('fonts/Poppins-Black.ttf') }}") format('truetype');
                font-weight: 900;
                font-style: normal;
            }

            @page {
                margin: 0;
                padding: 0;
            }

            body {
                font-family: 'Poppins';
            }

        </style>
	</head>

	<body style="background-image: url({{ public_path('img/main-bg-sangnila.png') }}); background-size: cover; background-position: center; ">
		<!-- Header -->
		<header style="background-image: url({{ public_path('img/header-bg-sangnila.png') }}); background-size: cover; background-position: center; color: white; padding: 1.5% 7%;">
			<table border="0" style="width: 100%; border-collapse: collapse;">
				<tr>
					<td rowspan="2" style="text-align: center; width: 0;">
						<img src="{{ public_path('img/sangnila_white.png') }}" width="120">
					</td>
					<td rowspan="2" style="width: 8%;"></td>
					<td style="vertical-align: middle;">
						<h1 class="font-bold" style="font-weight: bold; font-size: 20px; margin: 0;">PT. SANGNILA INTERAKTIF MEDIA DAN TEKNOLOGI</h1>
					</td>
				</tr>
				<tr>
					<td style="font-size: 11px;">
						<h3 style="line-height: .2">Jl Pasir Kaliki No. 25-27 Ruko Paskal Hyper Square Blok B70</h3>
						<h3 style="line-height: .2">Telp: +62 85693257411 Email: <a href="mailto:finance@sangnilaindonesia.com" style="text-decoration: none; color: white;">finance@sangnilaindonesia.com</a></h3>
						<h3 style="line-height: .2">Website: <a href="https://www.sangnilaindonesia.com" style="text-decoration: none; color: white;">www.sangnilaindonesia.com</a></h3>
					</td>
				</tr>
			</table>
		</header>

		<div style="height: 10px; width: 100%;">
			<img style="height: 100%; width: 100%; transform: scaleX(-1)" src="{{ public_path('img/header-bg-sangnila.png') }}" alt="">
		</div>

		<main style="position: relative; color: #ffffff;">
			<table border="0" width="100%" style="border-collapse: collapse; margin-bottom: 10%; padding: 0 7%">
				<!-- Sisa tagihan -->
				<tr>
					<td colspan="2">
						<h4 style="text-align: center;">Sisa tagihan: Rp. {{ number_format($invoice->amount, 2, ',', '.') }}</h4>
					</td>
				</tr>
				
				<!-- Data faktur -->
				<tr>
					<td style="width: 55%; line-height: .7;">
						<b style="color: rgb(42, 205, 255);">Pelanggan</b>
						<div>{{ $invoice->items[0]->course_student?->student->full_name ?? $invoice->items[0]->student->full_name ?? 'N/A' }}</div>
					</td>
					<td style="width: 65%; line-height: .7;">
						<b style="color: rgb(42, 205, 255);">Faktur#</b>
						<div>{{ $invoice->serial }}</div>
					</td>
				</tr>

				<tr><td colspan="4" style="height: 15px;"> {{-- gap line --}} </td></tr>

				<tr>
					<td rowspan="3" style="line-height: .7; vertical-align: top;">
						<b style="color: rgb(42, 205, 255);">Telepon</b>
						<div>{{ $invoice->items[0]->course_student?->student->phone_number ?? $invoice->items[0]->student->phone_number ?? 'N/A' }}</div>
					</td>
					<td style="line-height: .7; vertical-align: top;">
						<b style="color: rgb(42, 205, 255);">Tanggal</b>
						<div>{{ Carbon\Carbon::parse($invoice->invoice_date)->format('d/m/Y') }}</div>
					</td>
				</tr>

				<tr>
					<td style="line-height: .7; vertical-align: top;">
						<b style="color: rgb(42, 205, 255);">Jatuh Tempo</b>
						<div>{{ Carbon\Carbon::parse($invoice->payment_deadline)->format('d/m/Y') }}</div>
					</td>
				</tr>

				<tr>
					<td style="line-height: .7; vertical-align: top;">
						<b style="color: rgb(42, 205, 255);">Metode Pembayaran</b>
						<div>{{ ucwords($invoice->payment_method) }}</div>
					</td>
				</tr>
			</table>

			<!-- Tabel -->
			<table class="detail" style="border-collapse: collapse; width: 100%; border: 2px solid #7b94da;">
				<thead style="background-color: #7b94da; text-align: center;">
					<th style="border-right: 2px solid #475e9e; line-height: .7; padding: 10px;">No.</th>
					<th style="border-right: 2px solid #475e9e; line-height: .7; padding: 10px;">Keterangan</th>
					<th style="border-right: 2px solid #475e9e; line-height: .7; padding: 10px;">Qty</th>
					<th style="border-right: 2px solid #475e9e; line-height: .7; padding: 10px;">Harga Satuan</th>
					<th style="border-right: 2px solid #475e9e; line-height: .7; padding: 10px;">Diskon</th>
					<th style="border-right: 2px solid #475e9e; line-height: .7; padding: 10px;">Pajak</th>
					<th style="line-height: .7; padding: 5px">Jumlah (Rp.)</th>
				</thead>

				<tbody>
					@foreach($invoice->items as $item)
						@php
							$subtotal_per_item = ($item->course_student?->course->price ?? $item->other_course_price ?? 0) * $item->qty - $item->discount + $item->tax;
						@endphp

						<tr style="">
							<td style="padding: 10px; line-height: .7; border-bottom: 2px solid #7b94da; border-right: 2px solid #7b94da; text-align: center;">{{ $loop->iteration }}</td>
							<td style="padding: 10px; line-height: .7; border-bottom: 2px solid #7b94da; border-right: 2px solid #7b94da;">
								{{ $item->course_student?->course->course_name ?? $item->other_course ?? 'N/A' }}<br>
								Periode {{ $item->period }}<br>
								Estimasi pertemuan<br>
								{{ Carbon\Carbon::parse($item->start_estimation_date)->locale('id')->translatedFormat('d F Y') }} -<br>
								{{ Carbon\Carbon::parse($item->end_estimation_date)->locale('id')->translatedFormat('d F Y') }}
							</td>
							<td style="padding: 10px; line-height: .7; border-bottom: 2px solid #7b94da; border-right: 2px solid #7b94da;">{{ $item->qty }} PERIODE</td>
							<td style="padding: 10px; line-height: .7; border-bottom: 2px solid #7b94da; border-right: 2px solid #7b94da;">Rp{{ number_format(($item->course_student?->course->price ?? $item->other_course_price ?? 0), 2, ',', '.') }}</td>
							<td style="padding: 10px; line-height: .7; border-bottom: 2px solid #7b94da; border-right: 2px solid #7b94da;">{{ $item->discount ? 'Rp' . number_format($item->discount, 2, ',', '.') : '' }}</td>
							<td style="padding: 10px; line-height: .7; border-bottom: 2px solid #7b94da; border-right: 2px solid #7b94da;">{{ $item->tax ? 'Rp' . number_format($item->tax, 2, ',', '.') : '' }}</td>
							<td style="padding: 10px; line-height: .7; border-bottom: 2px solid #7b94da; border-left: 2px solid #7b94da">Rp{{ number_format($subtotal_per_item, 2, ',', '.') }}</td>
						</tr>
					@endforeach
				</tbody>
			</table>

			<!-- Totals -->
			<div style="page-break-inside: avoid; position: relative; height: auto; padding: 0 7%;">
				<table border="0" style=" width: 100%; border-collapse: collapse;">
					<tr style="border-bottom: 1px solid #7b94da">
						<td rowspan="3" style="width: 50%"></td>
						<td>
							<div>Subtotal</div>
						</td>
						<td style="text-align: right;">
							<div>Rp{{ number_format(($invoice->amount), 2, ',', '.') }}</div>
						</td>
					</tr>
					<tr style="border-bottom: 1px solid #7b94da">
						<td>
							<div style="font-weight: bold;">TOTAL</div>
						</td>
						<td style="text-align: right;">
							<div style="font-weight: bold">Rp{{ number_format(($invoice->amount), 2, ',', '.') }}</div>
						</td>
					</tr>
					<tr>
						<td>
							<div>Sisa Tagihan</div>
						</td>
						<td style="text-align: right;">
							<div>Rp{{ number_format(($invoice->amount), 2, ',', '.') }}</div>
						</td>
					</tr>
				</table>
			</div>
			
			<div style="page-break-inside: avoid; padding: 0 7%; margin-bottom: 6%; margin-top: 5%;">
				<table border="0" style="border-collapse: collapse; width:  100%;">
					<tr style="">
						<!-- Pesan -->
						<td style="color: rgb(42, 205, 255); line-height: .7;"><b>Pesan</b></td>
					</tr>
					<tr>
						<td style="line-height: .7; padding-bottom: 2%; vertical-align: top;"><span>**Mohon kirimkan bukti pembayaran anda ke finance@sangnilaindonesia.com, dan kami akan segera memberikan balasan konfirmasi melalui email.</span></td>
					</tr>
					<tr>
						<!-- Terbilang -->
						<td style="color: rgb(42, 205, 255); line-height: .7;"><b>Terbilang</b></td>
					</tr>
					<tr>
						<td style="text-transform: uppercase; font-weight: bold; line-height: .7;">{{ strtoupper($stringified_amount) }} rupiah</td>
					</tr>
				</table>
			</div>

			<div style="page-break-inside: avoid; padding: 0 7%;">
				<!-- Detail pembayaran -->
				<table border="0" style="width: 100%;">
					<tr><td colspan="2" style="color: rgb(42, 205, 255)"><b>Detail Pembayaran</b></td></tr>
					<tr>
						<td style="line-height: .7; width: 25%;">Nama Bank</td>
						<td style="line-height: .7">: {{ $invoice->payment_account->bank_name }}</td>
					</tr>
					<tr>
						<td style="line-height: .7; width: 25%;">Cabang Bank</td>
						<td style="line-height: .7">: {{ $invoice->payment_account->bank_branch_name }}</td>
					</tr>
					<tr>
						<td style="line-height: .7; width: 25%;">Nomor Akun Bank</td>
						<td style="line-height: .7">: {{ $invoice->payment_account->bank_account_number }}</td>
					</tr>
					<tr>
						<td style="line-height: .7; width: 25%;">Atas Nama</td>
						<td style="line-height: .7">: {{ $invoice->payment_account->bank_account_name }}</td>
					</tr>
				</table>
			</div>
		</main>
	</body>
</html>