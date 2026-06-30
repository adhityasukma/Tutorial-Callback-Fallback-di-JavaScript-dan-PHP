function selesai() {
    console.log("Proses telah selesai.");
}

function fallback() {
   console.log("Tidak ada callback, menjalankan proses cadangan.");
} 

function kerjakan(callback) {
   console.log("Sedang mengerjakan...");
   if (typeof callback === "function") {
      callback();
   } else {
      fallback();
  } 
}

kerjakan(selesai); //  callback
kerjakan();// fallback