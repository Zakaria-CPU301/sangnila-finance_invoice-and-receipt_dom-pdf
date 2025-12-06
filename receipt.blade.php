<!DOCTYPE html>
<html lang="en">
	<head>
		<meta charset="UTF-8" />
		<meta name="viewport" content="width=device-width, initial-scale=1.0" />
		<meta http-equiv="X-UA-Compatible" content="ie=edge" />
		<title>Receipt</title>
		<style>
			@font-face {
				font-family: "Poppins";
				src: url("{{ storage_path('fonts/Poppins-Light.ttf') }}")
					format("truetype");
				font-weight: 300;
				font-style: normal;
			}

			@font-face {
				font-family: "Poppins";
				src: url("{{ storage_path('fonts/Poppins-Regular.ttf') }}")
					format("truetype");
				 font-weight: 400; line-height: .7;
				font-style: normal;
			}

			@font-face {
				font-family: "Poppins";
				src: url("{{ storage_path('fonts/Poppins-SemiBold.ttf') }}")
					format("truetype");
				 font-weight: 400; line-height: .7;
				font-style: normal;
			}

			@font-face {
				font-family: "Poppins";
				src: url("{{ storage_path('fonts/Poppins-Bold.ttf') }}")
					format("truetype");
				font-weight: 700;
				font-style: normal;
			}

			@font-face {
				font-family: "Poppins";
				src: url("{{ storage_path('fonts/Poppins-Black.ttf') }}")
					format("truetype");
				font-weight: 900;
				font-style: normal;
			}

			@page {
				margin: 0;
				padding: 0;
			}

			body {
				font-family: "Poppins";
			}
		</style>
	</head>
	<body style="background-image: url({{ public_path('img/main-bg-sangnila.png') }}); background-size: cover; background-position: center;">
		<!-- HEADER -->
		<header style="background-image: url({{ public_path('img/header-bg-sangnila.png') }}); background-size: cover; background-position: center; color: white; padding: 1.5% 3%;">
			<table border="0" style="width: 100%;">
				<tr>
					<td rowspan="2" style="text-align: center; width: 0;">
						<img src="{{ public_path('img/sangnila_white.png') }}" width="160">
					</td>
					<td rowspan="2" style="width: 8%;"></td>
					<td style="">
						<h1 class="font-bold" style="font-weight: bold; font-size: 28px; line-height: .7; margin: 0;">PT. SANGNILA INTERAKTIF MEDIA DAN TEKNOLOGI</h1>
					</td>
				</tr>
				<tr>
					<td style="font-size: 14px;">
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

		<main style="padding-left: 3%;">
			<h1 style="text-transform: uppercase; color: white; font-size: 4em; margin: 0; line-height: .7; padding-top: 1.5%; padding-bottom: .3%; ">kwitansi</h1>

			<!-- RECEIPT DATA -->
			<table border="0" style="color: white; width: 100%; font-size: 23px; border-collapse: collapse;">
				<tr>
					<td style="padding: 10px 0; width: 23%;"><span style="line-height: .7; margin: 0;">Nomor</span></td>
					<td style="padding: 10px 0; width: 0; line-height: .7;"><span style="line-height: .7; margin: 0;">:</span></td>
					<td colspan="4"><span style="padding: 10px 5px; line-height: .7; margin: 0;"> {{ $receipt->serial }}</span></td>
				</tr>

				<tr><td colspan="4" style="height: 15px;"> {{-- gap line --}} </td></tr>

				<tr>
					<td style="padding: 10px 0; width: 23%;"><span style="line-height: .8; margin: 0;">Sudah terima dari</span></td>
					<td style="padding: 10px 0; width: 0; line-height: .7;"><span style="line-height: .7; margin: 0;">:</span></td>
					<td colspan="4"><span style="padding: 10px 5px; line-height: 0.8; margin: 0;">
							 {{ $receipt->sender_bank_account_name }} ({{
							$receipt->course_student?->student?->full_name ??
							$receipt->student?->full_name }})</span></td>
				</tr>
				<tr>
					<td style="padding: 5px 0; width: 23%;"><span style="line-height: .7; margin: 0;">Uang sejumlah</span></td>
					<td style="padding: 5px 0; width: 0; line-height: .7;"><span style="line-height: .7; margin: 0;">:</span></td>
					<td colspan="4" style="padding: 5px 5px; background-size: cover; background-position: center; background-image: url({{ public_path('img/header-bg-sangnila.png') }});"><span style="line-height: .7; margin: 0; width: 100%;"> {{ ucwords($stringified_amount) }} Rupiah</span></td>
				</tr>
				<tr>
					<td style="padding: 10px 0; width: 23%;"><span style="line-height: .7; margin: 0;">Untuk pembayaran</span></td>
					<td style="padding: 10px 0; width: 0; line-height: .7;"><span style="line-height: .7; margin: 0;">:</span></td>
					<td colspan="4" style="padding:10px 5px;">
						<span style="line-height: .7; margin: 0;">
							 Biaya Kursus {{
								$receipt->course_student?->course?->course_name ??
								$receipt->other_course }} Periode {{ $receipt->period }}</span></td>
				</tr>

				<tr><td colspan="4" style="height: 20px;"> {{-- gap line --}} </td></tr>

				<!-- PAYMENT DETAIL -->
				<tr>
					<td style="padding: 0px 0; width: 23%;"><h3 style="line-height: .7; margin: 0; font-weight: bold;">Via Bank {{ $receipt->payment_account->bank_name }}</h3></td>
					<td style="padding: 0px 0; width: 0; line-height: .7;"><h3 style="line-height: .7; margin: 0;">:</h3></td>
					<td colspan="4" style="padding: 10px 5px;"><h3 style="line-height: .7; margin: 0; font-weight: bold;"> {{ $receipt->payment_account->bank_account_number }}</h3></td>
				</tr>
				<tr>
					<td style="width: 23%;"><span style="line-height: .7; margin: 0;">Atas Nama</span></td>
					<td style="width: 0; line-height: .7;"><span style="line-height: .7; margin: 0;">:</span></td>
					<td colspan="4"><span style="padding: 10px 5px; line-height: .7; margin: 0;"> {{ $receipt->payment_account->bank_account_name }}</span></td>
				</tr>

				<tr><td colspan="4" style="height: 25px;"> {{-- gap line --}} </td></tr>

				<tr>
					<!-- AMOUNT -->
					<td colspan="4" style="vertical-align: bottom">
						<div style="font-weight: bold; padding: 5px 5px; background-position: center; background-size: cover; background-image: url({{ public_path('img/header-bg-sangnila.png') }}); line-height: .7;">
							<table border="0" style="width: 100%; border-collpase: collapse;">
								<tr>
									<td style="width: 42%;"><h3 style="line-height: .7; margin: 0; margin-right: 14%;">Terbilang Rp.</h3></td>
									<td style="width: 0;"><h3 style="line-height: .7; margin: 0;">:</h3></td>
									<td style="padding: 0 5px;"><h3 style="line-height: .7; margin: 0;"> {{ number_format($receipt->amount, 2, ',', '.') }}</h3></td>
								</tr>
							</table>
						</div>
					</td>

					<td>{{-- gap column --}}</td>
					
					<!-- SIGNATURE -->
					<td style="text-align: center; font-size: 20px;">
						<div style="line-height: .5;">Bandung, {{ Carbon\Carbon::parse($receipt->date)->locale('id')->translatedFormat('d F Y') }}</div>
						<div style=""><img style="" src="{{ public_path('img/TTD_Iswan.png') }}" width="150" /></div>
						<div style="line-height: .5; font-weight: bold;">Iswan Sudaryo</div>
					</td>
				</tr>
			</table>
		</main>
	</body>
</html>
