function selesai() {
    console.log("Proses telah selesai.");
}

function kerjakan(callback) {
    console.log("Sedang mengerjakan...");
    callback();
}

kerjakan(selesai);