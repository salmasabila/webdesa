$(document).ready(function(){ // Ketika halaman sudah siap (sudah selesai di load)
	// Kita sembunyikan dulu untuk loadingnya
	$("#loading").hide();
	$("#loading2").hide();
	
	$("#provinsi").change(function(){ // Ketika user mengganti atau memilih data provinsi
		$("#kota").hide(); // Sembunyikan dulu combobox kota nya
		$("#loading").show(); // Tampilkan loadingnya
	
		$.ajax({
			type: "POST", // Method pengiriman data bisa dengan GET atau POST
			url: "cek_petugas.php", // Isi dengan url/path file php yang dituju
			data: {provinsi : $("#provinsi").val()}, // data yang akan dikirim ke file yang dituju
			dataType: "json",
			beforeSend: function(e) {
				if(e && e.overrideMimeType) {
					e.overrideMimeType("application/json;charset=UTF-8");
				}
			},
			success: function(response){ // Ketika proses pengiriman berhasil
				$("#loading").hide(); // Sembunyikan loadingnya

				// set isi dari combobox kota
				// lalu munculkan kembali combobox kotanya
				$("#display_info").html(response.data_prov).show();
				//$("#display_info2").html("<tr><td></td><td><input name='provinsi' id='provinsi' type='text' size=\"25\"></td><td><div id='display_info'></div></td></tr>").show();
			},
			error: function (xhr, ajaxOptions, thrownError) { // Ketika ada error
				alert(thrownError); // Munculkan alert error
			}
		});
    });
$("#provinsi1").change(function(){ // Ketika user mengganti atau memilih data provinsi
		$("#kota").hide(); // Sembunyikan dulu combobox kota nya
		$("#loading").show(); // Tampilkan loadingnya
	
		$.ajax({
			type: "POST", // Method pengiriman data bisa dengan GET atau POST
			url: "cek_petugas.php", // Isi dengan url/path file php yang dituju
			data: {provinsi : $("#provinsi1").val()}, // data yang akan dikirim ke file yang dituju
			dataType: "json",
			beforeSend: function(e) {
				if(e && e.overrideMimeType) {
					e.overrideMimeType("application/json;charset=UTF-8");
				}
			},
			success: function(response){ // Ketika proses pengiriman berhasil
				$("#loading").hide(); // Sembunyikan loadingnya

				// set isi dari combobox kota
				// lalu munculkan kembali combobox kotanya
				$("#display_info1").html(response.data_prov).show();
				//$("#display_info2").html("<tr><td></td><td><input name='provinsi' id='provinsi' type='text' size=\"25\"></td><td><div id='display_info'></div></td></tr>").show();
			},
			error: function (xhr, ajaxOptions, thrownError) { // Ketika ada error
				alert(thrownError); // Munculkan alert error
			}
		});
    });
$("#provinsi2").change(function(){ // Ketika user mengganti atau memilih data provinsi
		$("#kota").hide(); // Sembunyikan dulu combobox kota nya
		$("#loading").show(); // Tampilkan loadingnya
	
		$.ajax({
			type: "POST", // Method pengiriman data bisa dengan GET atau POST
			url: "cek_petugas.php", // Isi dengan url/path file php yang dituju
			data: {provinsi : $("#provinsi2").val()}, // data yang akan dikirim ke file yang dituju
			dataType: "json",
			beforeSend: function(e) {
				if(e && e.overrideMimeType) {
					e.overrideMimeType("application/json;charset=UTF-8");
				}
			},
			success: function(response){ // Ketika proses pengiriman berhasil
				$("#loading").hide(); // Sembunyikan loadingnya

				// set isi dari combobox kota
				// lalu munculkan kembali combobox kotanya
				$("#display_info2").html(response.data_prov).show();
				//$("#display_info2").html("<tr><td></td><td><input name='provinsi' id='provinsi' type='text' size=\"25\"></td><td><div id='display_info'></div></td></tr>").show();
			},
			error: function (xhr, ajaxOptions, thrownError) { // Ketika ada error
				alert(thrownError); // Munculkan alert error
			}
		});
    });
$("#provinsi3").change(function(){ // Ketika user mengganti atau memilih data provinsi
		$("#kota").hide(); // Sembunyikan dulu combobox kota nya
		$("#loading").show(); // Tampilkan loadingnya
	
		$.ajax({
			type: "POST", // Method pengiriman data bisa dengan GET atau POST
			url: "cek_petugas.php", // Isi dengan url/path file php yang dituju
			data: {provinsi : $("#provinsi3").val()}, // data yang akan dikirim ke file yang dituju
			dataType: "json",
			beforeSend: function(e) {
				if(e && e.overrideMimeType) {
					e.overrideMimeType("application/json;charset=UTF-8");
				}
			},
			success: function(response){ // Ketika proses pengiriman berhasil
				$("#loading").hide(); // Sembunyikan loadingnya

				// set isi dari combobox kota
				// lalu munculkan kembali combobox kotanya
				$("#display_info3").html(response.data_prov).show();
				//$("#display_info2").html("<tr><td></td><td><input name='provinsi' id='provinsi' type='text' size=\"25\"></td><td><div id='display_info'></div></td></tr>").show();
			},
			error: function (xhr, ajaxOptions, thrownError) { // Ketika ada error
				alert(thrownError); // Munculkan alert error
			}
		});
    });
$("#provinsi4").change(function(){ // Ketika user mengganti atau memilih data provinsi
		$("#kota").hide(); // Sembunyikan dulu combobox kota nya
		$("#loading").show(); // Tampilkan loadingnya
	
		$.ajax({
			type: "POST", // Method pengiriman data bisa dengan GET atau POST
			url: "cek_petugas.php", // Isi dengan url/path file php yang dituju
			data: {provinsi : $("#provinsi4").val()}, // data yang akan dikirim ke file yang dituju
			dataType: "json",
			beforeSend: function(e) {
				if(e && e.overrideMimeType) {
					e.overrideMimeType("application/json;charset=UTF-8");
				}
			},
			success: function(response){ // Ketika proses pengiriman berhasil
				$("#loading").hide(); // Sembunyikan loadingnya

				// set isi dari combobox kota
				// lalu munculkan kembali combobox kotanya
				$("#display_info4").html(response.data_prov).show();
				//$("#display_info2").html("<tr><td></td><td><input name='provinsi' id='provinsi' type='text' size=\"25\"></td><td><div id='display_info'></div></td></tr>").show();
			},
			error: function (xhr, ajaxOptions, thrownError) { // Ketika ada error
				alert(thrownError); // Munculkan alert error
			}
		});
    });
	
});
