ACCEPTANCE CRITERIA

Berdasarkan baseline testing:				
Test Case	Rata2	Min	Max	Error
TC-PTS-001	605	469	803	0%
TC-PTS-002	1073	1034	1096	0%
				
				
Serta mengacu pada prinsip Heuristik Jakob Nielsen				
Batasan waktu respon				
100 ms	respons instan			
sd 1000 ms	menjaga alur pikiran pengguna tetap lancar			
1000 ms - 10.000 ms 	berharap prosesnya lebih cepat			
				
Juga Aturan praktis Buffer				
Througput dikurangi 20% sebagai batas toleransi				
Sehingga untuk Acceptance criteria yang akan digunnakan dalam pengujian performa dan load ditetapkan sbb:				
				
Performance 				
Rata2	3219	3 x nilai rata2 (maksimal)		
Max	3288	3x nilai max (maksimal)		
Error	0%			
Througput	tidak turun lebih dari 20%			
				
Load				
Rata2	6438	2x nilai performa		
90th/95th percentile	9657	3x nilai performa		
Error	<1%			
Througput	tidak turun drastis ke angka 0			
