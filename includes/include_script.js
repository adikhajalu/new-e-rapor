
function generateTahunAjaran2() {
    var today   = new Date();
    var tanggal = today.getFullYear() + "/" + (today.getMonth() + 1) + "/" + today.getDate();
    var options = '<option value="">-- Pilih Tahun Ajaran --</option>';
    $.ajax({
        url: '../proses/proses_get_tahun_ajaran.php',
        type: 'POST',
        data: {
            tanggal     : tanggal
        },
        success: function(response){
            var data = JSON.parse(response);
            if(data.isSuccessful){
                data.data.forEach(function(row){
                    options += `<option value="${escapeHtml(row.TAHUN_PELAJARAN)}">${escapeHtml(row.TAHUN_PELAJARAN)}</option>`;
                });
            }
            $("#select-tahun-ajaran").html(options);
            $("#select-tahun-ajaran2").html(options);
        }
    });

}

function generateTahunAjaran() {
    var today = new Date();
    var tahun = today.getFullYear();
    var bulan = today.getMonth() + 1; // January is 0
    var options = '<option value="">-- Pilih Tahun Ajaran --</option>';

    // Jika bulan >= 7 (Juli) maka tahun ajaran dimulai dari tahun ini
    // Jika bulan < 7 maka tahun ajaran dimulai dari tahun sebelumnya
    var tahunMulai = bulan >= 7 ? tahun : tahun - 1;

    // Generate 3 tahun ajaran dari yang terbaru (dibalik urutannya)
    for (var i = 0; i >= -2; i--) {
        var tahunAwal = tahunMulai + i;
        var tahunAkhir = tahunAwal + 1;
        var tahunAjaran = tahunAwal + "/" + tahunAkhir;

        options += "<option value='" + tahunAjaran + "'>" + tahunAjaran + "</option>";
    }

    $("#select-tahun-ajaran").html(options);
    $("#select-tahun-ajaran2").html(options);
}

function placeholderSearch(value) {
    var text = $("#search-type option[value='" + value + "']").text();

    if (text === "--Pilih--" || text === "--Pencari--") {
        $("#search-val").attr("placeholder", "Pilih Pencari...");
        return;
    }

    $("#search-val").attr("placeholder", "Cari " + text + "...");

}

function formatNull(val) {
    if (val === "-" || val === "--" || val === "" || val === null || val === undefined) {
        return "";
    }
    return val;
}

/*
 * ================= Keamanan: escape output =================
 * Gunakan saat menyisipkan DATA (dari server / input user) ke string HTML:
 *   - escapeHtml(v)    : isi elemen & nilai atribut biasa, contoh
 *                        "<td>" + escapeHtml(row.NAMA) + "</td>"
 *                        "<option value='" + escapeHtml(v) + "'>"
 *   - escapeJsAttr(v)  : argumen string JS di dalam atribut event, contoh
 *                        "onclick='hapus(\"" + escapeJsAttr(row.NIS) + "\")'"
 * Nilai null/undefined tetap diubah dengan String() seperti perilaku lama.
 */
function escapeHtml(value) {
    return String(value)
        .replace(/&/g, "&amp;")
        .replace(/</g, "&lt;")
        .replace(/>/g, "&gt;")
        .replace(/"/g, "&quot;")
        .replace(/'/g, "&#39;");
}

function escapeHtmlAttr(value) {
    return escapeHtml(value);
}

function escapeJsAttr(value) {
    // 1) escape sebagai isi string JS (aman untuk kutip " maupun '), 2) escape HTML untuk atribut.
    var js = JSON.stringify(String(value)).slice(1, -1)
        .replace(/'/g, "\\x27")
        .replace(/</g, "\\x3c")
        .replace(/>/g, "\\x3e");
    return escapeHtml(js);
}

/*
 * ================= Keamanan: CSRF & sesi =================
 * Setiap request AJAX ke server membawa token CSRF (window.CSRF_TOKEN, diisi oleh PHP)
 * di header X-CSRF-Token. Server menolak request tanpa token yang valid.
 */
if (window.jQuery) {
    jQuery.ajaxPrefilter(function (options, originalOptions, xhr) {
        if (!options.crossDomain && window.CSRF_TOKEN) {
            xhr.setRequestHeader("X-CSRF-Token", window.CSRF_TOKEN);
        }
    });

    jQuery(document).ajaxError(function (event, xhr) {
        var msg = "", ret = "";
        try { var j = JSON.parse(xhr.responseText); msg = j.msg || ""; ret = j.ret || ""; } catch (e) {}

        if (xhr.status === 401) {
            alert(msg || "Sesi anda telah berakhir, silakan login kembali.");
            window.location.href = "../index.php";
        } else if (xhr.status === 403 && ret === "-419") {
            // token CSRF kedaluwarsa (mis. login ulang di tab lain) -> muat ulang untuk token baru
            alert(msg || "Sesi halaman sudah kedaluwarsa, halaman akan dimuat ulang.");
            window.location.reload();
        } else if (xhr.status === 403) {
            alert(msg || "Anda tidak memiliki hak akses untuk melakukan aksi ini.");
        } else if (xhr.status >= 500) {
            if (typeof $ !== "undefined") { $("#loader-overlay").hide(); }
            alert(msg || "Terjadi kesalahan pada server, silakan coba beberapa saat lagi.");
        }
    });
}

/*
 * ================= Ringkasan data upload & filter "Lihat Hanya Data Invalid" =================
 * Halaman upload (feature/upload_*.php) menampilkan panel Total / Valid / Invalid dan jumlah
 * invalid pada chip .er-filter-invalid. Angka diambil dari "ringkasan" yang dikirim endpoint
 * daftar data upload (dihitung server dari SELURUH data upload pengguna, tidak terpengaruh filter).
 * Bila respons tidak membawa ringkasan, dihitung dari tabel preview sebagai cadangan.
 * Tidak mengubah perilaku filter (checkbox #kat-status-valid ditangani handler tiap halaman).
 */
function erRenderStatUpload(r) {
    var total = Number(r.total || 0), valid = Number(r.valid || 0), invalid = Number(r.invalid || 0);
    return "<span class='er-stat er-stat-total' title='Total seluruh data upload'><i class='ti ti-list-numbers'></i>Total <b>" + escapeHtml(total) + "</b></span>"
         + "<span class='er-stat er-stat-valid' title='Data valid (siap disimpan)'><i class='ti ti-circle-check'></i>Valid <b>" + escapeHtml(valid) + "</b></span>"
         + "<span class='er-stat er-stat-invalid" + (invalid > 0 ? " is-active" : "") + "' title='Data tidak valid (perlu diperbaiki / dihapus)'><i class='ti ti-alert-circle'></i>Invalid <b>" + escapeHtml(invalid) + "</b></span>";
}

if (window.jQuery) {
    jQuery(function ($) {
        var $chip = $(".er-filter-invalid");
        var table = document.getElementById("preview-table");
        if (!$chip.length || !table) { return; }

        var $text  = $chip.find(".er-filter-invalid__text");
        var $count = $chip.find(".er-filter-invalid__count");
        var $icon  = $chip.find(".er-filter-invalid__icon");
        var $cb    = $chip.find("input[type=checkbox]");
        var teksAsli = $text.text();

        // Panel ringkasan disisipkan sebelum chip filter.
        var $panel = $("<div class='er-upload-ringkasan' aria-live='polite' hidden></div>");
        $chip.before($panel);

        var ringkasanServer = null;   // ringkasan terakhir dari server

        function hitungDariTabel() {
            var invalid = table.querySelectorAll("tbody .er-status-bad").length;
            var valid   = table.querySelectorAll("tbody .er-status-yes").length;
            return { total: invalid + valid, valid: valid, invalid: invalid };
        }

        function perbarui() {
            // Saat filter aktif, tabel hanya berisi data invalid -> wajib memakai angka server.
            var r = ringkasanServer || ($cb.is(":checked") ? null : hitungDariTabel());

            $chip.removeClass("has-invalid is-clean");
            $icon.removeClass("ti-circle-check").addClass("ti-alert-triangle");
            $text.text(teksAsli);

            if (!r || r.total === 0) {
                $panel.prop("hidden", true).empty();
                $count.prop("hidden", true);
                return;
            }

            $panel.html(erRenderStatUpload(r)).prop("hidden", false);

            if (r.invalid > 0) {
                $chip.addClass("has-invalid");
                $count.text(r.invalid).prop("hidden", false).attr("title", r.invalid + " baris data invalid");
            } else {
                $chip.addClass("is-clean");
                $icon.removeClass("ti-alert-triangle").addClass("ti-circle-check");
                $count.text("0").prop("hidden", false).attr("title", "Tidak ada data invalid");
                if (!$cb.is(":checked")) { $text.text("Semua data valid"); }
            }
        }

        // Ambil ringkasan dari respons endpoint daftar data upload.
        $(document).ajaxSuccess(function (event, xhr, settings) {
            if (!/proses_get_[a-z_]*(temp|_siswa_list)[a-z_]*\.php/.test(settings.url || "")) { return; }
            try {
                var j = JSON.parse(xhr.responseText);
                if (j && j.ringkasan && typeof j.ringkasan.total !== "undefined") {
                    ringkasanServer = {
                        total: Number(j.ringkasan.total), valid: Number(j.ringkasan.valid), invalid: Number(j.ringkasan.invalid)
                    };
                    perbarui();
                }
            } catch (e) { /* abaikan respons non-JSON */ }
        });

        new MutationObserver(perbarui).observe(table, { childList: true, subtree: true });
        $cb.on("change", perbarui);
        perbarui();
    });
}

/*
 * Input "Lokal" kelas (#urut, mis. X.[lokal]): hanya bilangan bulat positif 1-99.
 * Berlaku untuk semua halaman; server tetap memvalidasi format kelas (require_kelas_format).
 */
if (window.jQuery) {
    jQuery(function ($) {
        var SELECTOR_LOKAL = 'input#urut[placeholder="Lokal"]';
        $(SELECTOR_LOKAL).attr({ min: 1, max: 99, step: 1, inputmode: "numeric" });

        // Tolak karakter non-angka (input number tetap menerima "-", "+", "e", "." bila tidak dicegah).
        $(document).on("keydown", SELECTOR_LOKAL, function (e) {
            if (["-", "+", "e", "E", ".", ","].indexOf(e.key) !== -1) { e.preventDefault(); }
        });

        // Bersihkan hasil tempel / panah / ketikan: buang selain angka & nol di depan, maksimal 2 digit.
        $(document).on("input change", SELECTOR_LOKAL, function () {
            var bersih = String(this.value || "").replace(/\D/g, "").replace(/^0+/, "").slice(0, 2);
            if (this.value !== bersih) { this.value = bersih; }
        });
    });
}
