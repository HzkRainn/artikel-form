// Generate token unik untuk TAB ini
let tabToken = localStorage.getItem("AF_TAB_TOKEN");

// Jika tabToken belum ada → tab ini dianggap TAB BARU
if (!tabToken) {
    tabToken = "TAB_" + Math.random().toString(36).substring(2, 12);
    localStorage.setItem("AF_TAB_TOKEN", tabToken);

    // PENTING: Hapus semua cookie session lama untuk tab ini saja
    document.cookie = "AF_ARTIKEL_SESSID=; expires=Thu, 01 Jan 1970 00:00:00 UTC; path=/artikel_form";
    document.cookie = "AF_NOLOGIN=; expires=Thu, 01 Jan 1970 00:00:00 UTC; path=/artikel_form";
}

// Kirim token ke server via cookie
document.cookie = "AF_TAB_TOKEN=" + tabToken + "; path=/artikel_form";