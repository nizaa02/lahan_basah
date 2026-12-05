<?php
$page = $_GET['page'] ?? 'beranda';

$materi = [
    'pengertian' => [
        'judul' => 'Pengertian Lahan Basah',
        'gambar' => 'https://asiasociety.org/files/uploads/371images/140107_POD_Indonesia.jpg',
        'isi' => 'Lahan basah merupakan wilayah yang tanahnya selalu tergenang air atau memiliki kandungan air tinggi, baik secara permanen maupun musiman. Lahan basah dapat berupa rawa, sungai, danau, hutan mangrove, dan lahan gambut.',
        // DITAMBAH: paragraf penjelasan
        'paragraf' => [
            'Secara sederhana, lahan basah adalah daerah yang "basah" karena air. Air di lahan basah bisa menggenang sepanjang tahun, tetapi bisa juga hanya muncul pada musim hujan lalu surut ketika musim kemarau. Air tersebut dapat berupa air tawar, air payau (campuran air tawar dan air laut), maupun air asin.',
            'Para ahli biasanya mengenali lahan basah dari tiga tanda utama. Pertama, adanya air, baik di permukaan maupun di dalam tanah. Kedua, tanahnya jenuh air sehingga kekurangan udara (oksigen). Ketiga, tumbuhan yang hidup di sana adalah tumbuhan yang tahan terhadap kondisi basah, misalnya purun, galam, dan bakau.',
            'Pada tahun 1971, banyak negara menandatangani perjanjian internasional bernama Konvensi Ramsar di kota Ramsar, Iran. Perjanjian ini bertujuan melindungi lahan basah di seluruh dunia. Setiap tanggal 2 Februari diperingati sebagai Hari Lahan Basah Sedunia.',
            'Lahan basah sering dianggap sebagai tanah yang kotor, berlumpur, dan tidak berguna. Pandangan itu keliru. Lahan basah justru termasuk ekosistem yang paling penting karena menjadi tempat hidup banyak makhluk hidup, menyimpan air, dan menjaga lingkungan tetap seimbang.'
        ],
        'poin' => [
            'Memiliki kandungan air yang tinggi.',
            'Menjadi tempat hidup berbagai tumbuhan dan hewan.',
            'Memiliki tanah yang dipengaruhi oleh keberadaan air.',
            'Berperan penting dalam menjaga keseimbangan lingkungan.',
            // DITAMBAH
            'Airnya bisa tergenang permanen (sepanjang tahun) atau musiman (hanya saat hujan).',
            'Airnya bisa berupa air tawar, air payau, atau air asin.',
            'Tumbuhan yang hidup di dalamnya mampu bertahan di tanah yang basah.',
            'Contohnya: rawa, sungai, danau, gambut, mangrove, dan sawah pasang surut.'
        ],
        // DITAMBAH: fakta menarik
        'tahukah' => 'Hari Lahan Basah Sedunia diperingati setiap tanggal 2 Februari, sesuai tanggal penandatanganan Konvensi Ramsar pada tahun 1971.'
    ],

    'karakteristik' => [
        'judul' => 'Karakteristik Lahan Basah Kalimantan Selatan',
        'gambar' => 'https://image.idntimes.com/post/20210915/jupiterzet-ch6qgvjgvow-899b59f0f65acad798d392c407f4ab92-9454d9aee64af19da060ea46b1fa1eb3.jpg',
        'isi' => 'Kalimantan Selatan memiliki banyak wilayah lahan basah yang dipengaruhi oleh sungai, rawa, dan kawasan pesisir. Kondisi tersebut membuat wilayah ini memiliki ekosistem yang beragam dan kehidupan masyarakat yang dekat dengan perairan.',
        'paragraf' => [
            'Kalimantan Selatan memiliki dataran yang cukup rendah dan landai, terutama di bagian tengah dan selatan. Dataran rendah ini dialiri banyak sungai besar, seperti Sungai Barito dan Sungai Martapura. Karena permukaan tanahnya rendah, air mudah menggenang dan membentuk rawa.',
            'Beberapa sungai di Kalimantan Selatan dipengaruhi oleh pasang surut air laut. Saat air laut pasang, air sungai ikut naik. Saat air laut surut, air sungai ikut turun. Karena itu, kehidupan masyarakat di sini sangat dekat dengan irama air. Kota Banjarmasin bahkan dijuluki "Kota Seribu Sungai".',
            'Kondisi air yang berubah-ubah mengikuti musim membuat lahan basah di Kalimantan Selatan memiliki dua suasana. Pada musim hujan, banyak daerah rawa yang tergenang dalam. Pada musim kemarau, genangan menyusut dan sebagian tanah tampak kering. Tumbuhan dan hewan di sana sudah menyesuaikan diri dengan perubahan ini.',
            'Masyarakat Banjar yang tinggal di wilayah ini telah lama beradaptasi dengan lingkungan rawa. Mereka membangun rumah panggung agar tidak terendam air, bahkan ada rumah yang dibangun terapung di atas sungai yang disebut rumah lanting.'
        ],
        'poin' => [
            'Banyak ditemukan sungai dan rawa.',
            'Sebagian wilayah mengalami genangan air musiman.',
            'Memiliki tanah gambut dan tanah rawa.',
            'Mendukung kegiatan perikanan dan pertanian.',
            'Menjadi habitat berbagai flora dan fauna.',
            // DITAMBAH
            'Dataran rendah dan landai sehingga air mudah menggenang.',
            'Sebagian sungai dipengaruhi pasang surut air laut.',
            'Masyarakat membangun rumah panggung dan rumah lanting (rumah terapung).',
            'Sungai menjadi jalur transportasi dan pusat kegiatan ekonomi, misalnya pasar terapung.'
        ],
        'tahukah' => 'Pasar terapung, tempat penjual dan pembeli bertransaksi di atas perahu (jukung), adalah salah satu ciri budaya sungai masyarakat Banjar. Contohnya Pasar Terapung Lok Baintan di Sungai Martapura.'
    ],

    'jenis' => [
        'judul' => 'Jenis-Jenis Lahan Basah',
        'gambar' => 'https://image.idntimes.com/post/20210915/jupiterzet-ch6qgvjgvow-899b59f0f65acad798d392c407f4ab92-9454d9aee64af19da060ea46b1fa1eb3.jpg',
        'isi' => 'Lahan basah memiliki beberapa jenis berdasarkan kondisi air, tanah, dan lingkungan sekitarnya. Di Kalimantan Selatan, jenis yang dapat dijumpai antara lain rawa lebak, rawa pasang surut, lahan gambut, sungai, dan kawasan mangrove.',
        'paragraf' => [
            'Lahan basah dibagi menjadi dua kelompok besar. Kelompok pertama adalah lahan basah alami, yaitu yang terbentuk sendiri oleh alam seperti rawa, sungai, danau, gambut, dan mangrove. Kelompok kedua adalah lahan basah buatan, yaitu yang dibuat manusia seperti sawah, kolam ikan, waduk, dan saluran irigasi.',
            'Rawa lebak terbentuk di dataran rendah yang cekung. Daerah ini tergenang ketika sungai meluap atau hujan deras, lalu airnya perlahan surut. Rawa pasang surut berada dekat muara sungai atau pantai, sehingga tinggi muka airnya naik turun mengikuti pasang surut air laut.',
            'Lahan gambut terbentuk dari timbunan sisa-sisa tumbuhan yang tidak membusuk sempurna karena terendam air. Proses ini berlangsung sangat lama, bisa ratusan hingga ribuan tahun. Karena itu, gambut yang sudah rusak sangat sulit dipulihkan.',
            'Mangrove atau hutan bakau tumbuh di tepi pantai dan muara sungai yang terkena air laut. Mangrove adalah benteng alami yang melindungi pantai dari gelombang dan pengikisan (abrasi).'
        ],
        'poin' => [
            'Rawa lebak: wilayah rendah yang tergenang akibat luapan air sungai atau hujan.',
            'Rawa pasang surut: wilayah yang dipengaruhi perubahan pasang dan surut air.',
            'Lahan gambut: wilayah dengan tanah yang terbentuk dari penumpukan sisa tumbuhan.',
            'Sungai: aliran air yang menjadi bagian penting ekosistem lahan basah.',
            'Mangrove: ekosistem pesisir yang dipengaruhi oleh air laut.',
            // DITAMBAH
            'Lahan basah alami: terbentuk oleh alam, contohnya rawa, danau, dan mangrove.',
            'Lahan basah buatan: dibuat manusia, contohnya sawah, kolam, dan waduk.'
        ],
        'tahukah' => 'Sawah juga termasuk lahan basah buatan. Jadi, nasi yang kamu makan sehari-hari sering berasal dari ekosistem lahan basah!'
    ],

    'persebaran' => [
        'judul' => 'Persebaran Lahan Basah di Kalimantan Selatan',
        'gambar' => 'https://img.antaranews.com/cache/730x487/2025/09/12/IMG_0464.jpeg',
        'isi' => 'Lahan basah tersebar di berbagai kabupaten dan kota di Kalimantan Selatan. Wilayah yang memiliki rawa, sungai, dan kawasan pesisir menjadi bagian penting dari ekosistem lahan basah daerah ini.',
        'paragraf' => [
            'Lahan basah di Kalimantan Selatan tidak berada di satu tempat saja. Bagian tengah dan selatan provinsi ini didominasi dataran rendah dengan banyak sungai dan rawa. Sementara itu, bagian timur dan selatan yang berbatasan dengan laut memiliki kawasan pesisir dan mangrove.',
            'Kabupaten Hulu Sungai Utara, dengan pusatnya di Amuntai, terkenal dengan rawa lebaknya yang luas. Di sana terdapat kawasan Danau Panggang dan sekitarnya, tempat masyarakat memelihara itik Alabio, kerbau rawa, dan menangkap ikan.',
            'Kabupaten Barito Kuala berada di tepi Sungai Barito. Di wilayah ini terdapat Pulau Kaget, kawasan suaka margasatwa yang menjadi tempat hidup bekantan. Sementara itu, Kota Banjarmasin sebagai ibu kota provinsi dibelah oleh banyak sungai dan anak sungai.',
            'Karena tersebar luas, kerusakan lahan basah di satu daerah dapat berdampak ke daerah lain. Misalnya, rusaknya rawa di bagian hulu dapat membuat banjir di bagian hilir menjadi lebih parah.'
        ],
        'poin' => [
            'Banjarmasin: dikenal dengan sungai dan kawasan permukiman yang dekat dengan perairan.',
            'Hulu Sungai Utara: memiliki kawasan rawa lebak yang luas.',
            'Barito Kuala: memiliki kawasan sungai dan rawa.',
            'Tanah Laut: memiliki ekosistem perairan dan kawasan pesisir.',
            'Tanah Bumbu dan Kotabaru: memiliki kawasan pesisir dan mangrove.',
            // DITAMBAH
            'Banjarmasin juga dijuluki "Kota Seribu Sungai" karena banyaknya sungai di dalam kota.',
            'Pulau Kaget (Barito Kuala): kawasan suaka margasatwa tempat hidup bekantan.',
            'Bagian pesisir menjadi tempat tumbuh mangrove yang melindungi pantai.'
        ],
        'tahukah' => 'Sungai Barito, salah satu sungai besar di Kalimantan, mengalir melewati Kalimantan Selatan dan bermuara di Laut Jawa. Sungai ini menjadi jalur penting transportasi sejak zaman dahulu.'
    ],

    'flora' => [
        'judul' => 'Flora Lahan Basah',
        'gambar' => 'https://pantaugambut.id/storage/medias/27/IMG_33361.JPG',
        'isi' => 'Flora lahan basah merupakan tumbuhan yang mampu hidup pada lingkungan dengan kandungan air tinggi. Tumbuhan tersebut memiliki peran penting dalam menjaga kestabilan tanah, menyediakan makanan, dan menjadi tempat berlindung bagi hewan.',
        'paragraf' => [
            'Tidak semua tumbuhan bisa hidup di tanah yang selalu basah, karena akar membutuhkan udara. Tumbuhan lahan basah punya cara khusus untuk bertahan. Contohnya, tumbuhan bakau memiliki akar napas dan akar tunjang yang mencuat ke atas lumpur agar tetap bisa mengambil udara dan berdiri kokoh.',
            'Purun tumbuh bergerombol di rawa dan batangnya berbentuk seperti tabung ramping. Batang purun dikeringkan lalu dianyam menjadi tikar, tas, topi, dan berbagai kerajinan. Galam adalah pohon yang tahan genangan dan kayunya sering dipakai sebagai tiang atau pancang untuk bangunan di atas tanah lunak.',
            'Nipah tumbuh di tepi sungai dan muara yang berlumpur. Daunnya dapat dipakai untuk atap rumah dan anyaman. Eceng gondok mengapung di permukaan air dan cepat berkembang biak. Jika terlalu banyak, eceng gondok bisa menutupi permukaan air dan mengganggu kehidupan di bawahnya, tetapi batangnya juga dapat dimanfaatkan sebagai bahan kerajinan.',
            'Selain menjadi sumber makanan dan bahan kerajinan, tumbuhan lahan basah menahan tanah agar tidak mudah terkikis, menyaring kotoran dalam air, serta memberi tempat bersarang dan berlindung bagi hewan.'
        ],
        'poin' => [
            'Purun: tumbuhan rawa yang dapat dimanfaatkan sebagai bahan kerajinan.',
            'Galam: tumbuhan yang dapat ditemukan di kawasan rawa dan gambut.',
            'Nipah: tumbuhan pesisir yang tumbuh di lingkungan berlumpur.',
            'Bakau: tumbuhan khas ekosistem mangrove.',
            'Eceng gondok: tumbuhan air yang mengapung di permukaan perairan.',
            'Rambai: tumbuhan yang dapat ditemukan di lingkungan perairan.',
            // DITAMBAH
            'Akar bakau (akar napas dan akar tunjang) membantu bernapas dan menahan gelombang.',
            'Kayu galam sering dipakai sebagai tiang pancang bangunan di tanah lunak.',
            'Daun nipah dapat dipakai sebagai atap dan bahan anyaman.',
            'Tumbuhan lahan basah membantu menyaring air dan menahan tanah dari pengikisan.'
        ],
        'tahukah' => 'Eceng gondok bisa berkembang biak sangat cepat sehingga sering disebut gulma air. Namun, jika dikelola dengan baik, tumbuhan ini bisa diolah menjadi kerajinan yang bernilai ekonomi.'
    ],

    'fauna' => [
        'judul' => 'Fauna Lahan Basah',
        'gambar' => 'https://cdn.antaranews.com/cache/1200x800/2023/11/24/IMG-20231124-WA0000_3.jpg',
        'isi' => 'Lahan basah menjadi habitat berbagai jenis hewan. Keberadaan air dan tumbuhan menyediakan sumber makanan serta tempat berkembang biak bagi fauna yang hidup di dalamnya.',
        'paragraf' => [
            'Fauna lahan basah sangat beragam, mulai dari hewan kecil seperti serangga air, udang, dan siput, hingga hewan besar seperti primata dan reptil. Banyak di antaranya bergantung penuh pada air dan tumbuhan di lahan basah untuk mencari makan, bertelur, dan membesarkan anak.',
            'Bekantan adalah primata endemik Kalimantan, artinya hanya ada di pulau ini. Ciri khasnya adalah hidung yang besar, terutama pada bekantan jantan. Bekantan pandai berenang dan makan daun-daunan, terutama di hutan mangrove dan tepi sungai. Karena habitatnya terus berkurang, bekantan kini termasuk satwa yang terancam punah dan dilindungi. Bekantan juga menjadi maskot Provinsi Kalimantan Selatan.',
            'Ikan gabus (di Kalimantan Selatan dikenal sebagai haruan) dan ikan papuyu (betok) adalah ikan air tawar yang banyak hidup di rawa. Kedua ikan ini mampu bertahan di air yang sedikit oksigen, bahkan tahan ketika air rawa menyusut pada musim kemarau. Ikan-ikan ini menjadi sumber protein bagi masyarakat.',
            'Rawa juga menjadi tempat singgah dan mencari makan burung air, seperti bangau dan berbagai jenis burung lainnya. Biawak dan ular air hidup di sekitar tepi perairan dan membantu menjaga keseimbangan rantai makanan.'
        ],
        'poin' => [
            'Bekantan: primata khas Kalimantan yang dapat hidup di kawasan mangrove dan hutan rawa.',
            'Ikan gabus: ikan air tawar yang dapat ditemukan di perairan rawa.',
            'Ikan papuyu: ikan air tawar yang dikenal masyarakat Kalimantan Selatan.',
            'Burung air: memanfaatkan kawasan rawa sebagai tempat mencari makan.',
            'Biawak: reptil yang dapat ditemukan di sekitar perairan.',
            // DITAMBAH
            'Bekantan adalah hewan endemik Kalimantan dan menjadi maskot Provinsi Kalimantan Selatan.',
            'Bekantan jantan memiliki hidung yang besar dan panjang.',
            'Ikan gabus dikenal masyarakat Banjar dengan nama haruan, sedangkan papuyu disebut juga betok.',
            'Udang, kepiting, dan siput juga hidup di lahan basah dan menjadi makanan hewan lain.'
        ],
        'tahukah' => 'Endemik berarti hanya ditemukan di satu wilayah tertentu di dunia. Bekantan tidak ada di negara atau pulau lain selain Kalimantan, sehingga kalau habitatnya hilang, hewan ini bisa punah.'
    ],

    'manfaat' => [
        'judul' => 'Manfaat Lahan Basah',
        'gambar' => 'https://cdn.antaranews.com/cache/1200x800/2022/03/26/IMG20220325150331_1.jpg',
        'isi' => 'Lahan basah memberikan banyak manfaat bagi kehidupan manusia dan lingkungan. Ekosistem ini tidak hanya menjadi tempat hidup berbagai organisme, tetapi juga membantu menjaga keseimbangan alam.',
        'paragraf' => [
            'Salah satu manfaat terbesar lahan basah adalah sebagai "spons raksasa". Ketika hujan lebat, lahan basah menyerap dan menampung air sehingga air tidak langsung mengalir ke permukiman. Saat kemarau, air yang tersimpan dilepaskan perlahan sehingga persediaan air tetap ada. Karena itu, lahan basah membantu mengurangi banjir dan kekeringan.',
            'Lahan basah juga berfungsi sebagai penyaring alami. Ketika air melewati tumbuhan dan tanah di rawa, sebagian kotoran dan zat berbahaya tertahan, sehingga air menjadi lebih bersih. Mangrove di pesisir menahan gelombang dan mencegah abrasi sehingga garis pantai tetap terjaga.',
            'Lahan gambut dan tumbuhan di lahan basah menyimpan karbon dalam jumlah besar. Karbon ini membantu menjaga agar udara tidak terlalu panas. Jika gambut rusak atau terbakar, karbon dilepas ke udara sebagai gas karbon dioksida yang menyebabkan pemanasan global.',
            'Bagi manusia, lahan basah menyediakan pangan seperti padi, ikan, dan sayuran, serta bahan kerajinan seperti purun. Lahan basah juga menjadi tempat wisata dan sarana belajar tentang alam.'
        ],
        'poin' => [
            'Menyimpan dan mengatur ketersediaan air.',
            'Mengurangi risiko banjir dengan menampung air.',
            'Menjadi habitat flora dan fauna.',
            'Membantu menyerap dan menyimpan karbon.',
            'Mendukung kegiatan pertanian dan perikanan.',
            'Menjadi sumber mata pencaharian masyarakat.',
            // DITAMBAH
            'Menyaring dan membersihkan air secara alami.',
            'Mencegah kekeringan karena menyimpan cadangan air.',
            'Mangrove melindungi pantai dari gelombang dan abrasi.',
            'Menjadi tempat wisata dan sarana pendidikan lingkungan.'
        ],
        'tahukah' => 'Lahan basah sering dijuluki "ginjal bumi" karena fungsinya menyaring air, mirip ginjal pada tubuh kita yang menyaring darah.'
    ],

    'pemanfaatan' => [
        'judul' => 'Pemanfaatan Lahan Basah oleh Masyarakat',
        'gambar' => 'https://asiasociety.org/files/uploads/371images/140107_POD_Indonesia.jpg',     
        'isi' => 'Masyarakat Kalimantan Selatan memanfaatkan lahan basah untuk berbagai kegiatan ekonomi dan kebutuhan sehari-hari. Pemanfaatannya perlu dilakukan dengan memperhatikan kelestarian lingkungan.',
        'paragraf' => [
            'Sejak dahulu, masyarakat Banjar hidup berdampingan dengan lahan basah. Mereka tidak melawan air, tetapi belajar menyesuaikan diri. Salah satu contohnya adalah sistem pertanian di lahan rawa dengan membuat saluran air kecil yang disebut handil untuk mengatur keluar masuk air.',
            'Di bidang pertanian, masyarakat menanam padi di lahan rawa dengan menyesuaikan jenis padi dan waktu tanam dengan naik turunnya air. Di bidang perikanan, masyarakat menangkap ikan dengan alat tradisional dan juga membudidayakan ikan di kolam atau keramba. Di Hulu Sungai Utara, masyarakat juga beternak itik Alabio dan kerbau rawa.',
            'Purun diolah menjadi tikar, bakul, tas, dan topi. Kerajinan ini bernilai ekonomi dan menjadi sumber penghasilan, terutama bagi para pengrajin di daerah rawa. Sungai juga menjadi jalur transportasi dengan perahu (jukung dan kelotok) serta menjadi tempat berdagang, seperti pasar terapung.',
            'Pemanfaatan lahan basah harus dilakukan dengan bijak. Jika diambil terus-menerus tanpa menjaganya, lahan basah dapat rusak dan manfaatnya hilang. Pemanfaatan yang bijak berarti mengambil seperlunya sambil tetap menjaga kelestarian.'
        ],
        'poin' => [
            'Pertanian: pemanfaatan lahan rawa untuk kegiatan bercocok tanam.',
            'Perikanan: kegiatan menangkap dan membudidayakan ikan.',
            'Kerajinan: pemanfaatan purun sebagai bahan anyaman.',
            'Transportasi: sungai digunakan sebagai jalur transportasi.',
            'Pariwisata: kawasan sungai dan alam rawa dapat menjadi objek wisata.',
            // DITAMBAH
            'Peternakan: beternak itik dan kerbau rawa di daerah rawa lebak.',
            'Perdagangan: pasar terapung menjadi tempat jual beli di atas sungai.',
            'Hasil olahan: ikan diolah menjadi makanan seperti ikan asin dan ikan fermentasi (wadi).',
            'Pemanfaatan harus bijak agar lahan basah tetap lestari untuk generasi berikutnya.'
        ],
        'tahukah' => 'Kerajinan anyaman purun dari Kalimantan Selatan sudah dikenal luas dan dapat dibuat menjadi berbagai barang seperti tas, tikar, dan hiasan.'
    ],

    'ancaman' => [
        'judul' => 'Ancaman terhadap Lahan Basah',
        'gambar' => 'https://img.antaranews.com/cache/730x487/2025/09/12/IMG_0464.jpeg',
        'isi' => 'Lahan basah menghadapi berbagai ancaman akibat aktivitas manusia dan perubahan lingkungan. Kerusakan lahan basah dapat mengganggu keseimbangan ekosistem serta kehidupan masyarakat di sekitarnya.',
        'paragraf' => [
            'Pencemaran adalah ancaman yang paling mudah kita lihat. Sampah plastik, limbah rumah tangga, dan limbah pabrik yang dibuang ke sungai dan rawa membuat air kotor. Akibatnya, ikan dan makhluk hidup lain bisa mati, dan air menjadi tidak layak digunakan.',
            'Alih fungsi lahan terjadi ketika rawa ditimbun atau dikeringkan untuk dijadikan perumahan, jalan, kebun, atau tambang. Jika rawa hilang, tempat penampungan air alami ikut hilang sehingga banjir lebih mudah terjadi dan hewan kehilangan tempat tinggal.',
            'Kebakaran lahan gambut sangat berbahaya. Gambut yang kering mudah terbakar, dan api bisa menjalar di bawah permukaan tanah sehingga sulit dipadamkan. Asapnya mengganggu pernapasan, mengganggu transportasi, dan melepaskan banyak karbon ke udara.',
            'Penebangan vegetasi secara berlebihan, seperti menebang mangrove, membuat pantai kehilangan pelindung dan tanah mudah terkikis. Semua ancaman ini membuat habitat flora dan fauna menyusut, sehingga beberapa hewan, termasuk bekantan, semakin terancam punah.'
        ],
        'poin' => [
            'Pencemaran air akibat sampah dan limbah.',
            'Alih fungsi lahan yang tidak memperhatikan lingkungan.',
            'Kebakaran pada kawasan lahan gambut.',
            'Penebangan vegetasi secara berlebihan.',
            'Kerusakan habitat flora dan fauna.',
            // DITAMBAH
            'Sampah plastik yang menumpuk menghambat aliran air dan membahayakan hewan.',
            'Rawa yang ditimbun membuat banjir lebih mudah terjadi.',
            'Asap kebakaran gambut mengganggu kesehatan dan aktivitas masyarakat.',
            'Hilangnya mangrove membuat pantai mudah terkena abrasi.'
        ],
        'tahukah' => 'Gambut yang sudah kering sangat mudah terbakar dan apinya bisa bertahan di bawah tanah. Karena itu, mencegah kebakaran jauh lebih baik daripada memadamkannya.'
    ],

    'pelestarian' => [
        'judul' => 'Upaya Pelestarian Lahan Basah',
        'gambar' => 'https://cdn.antaranews.com/cache/1200x800/2022/03/26/IMG20220325150331_1.jpg',
        'isi' => 'Pelestarian lahan basah merupakan upaya untuk menjaga fungsi ekosistem agar tetap bermanfaat bagi manusia dan makhluk hidup lainnya. Setiap orang dapat berpartisipasi dalam menjaga lingkungan lahan basah.',
        'paragraf' => [
            'Melestarikan lahan basah bukan hanya tugas pemerintah atau para ahli. Siswa pun bisa ikut berperan lewat tindakan sederhana setiap hari. Hal paling dasar adalah tidak membuang sampah ke sungai, parit, dan rawa, serta membiasakan membuang sampah pada tempatnya.',
            'Upaya lain adalah menanam kembali tumbuhan yang cocok, misalnya menanam bakau di pesisir yang gundul atau menjaga tumbuhan di tepi sungai. Pemerintah dan masyarakat juga dapat menetapkan kawasan tertentu sebagai kawasan lindung, seperti suaka margasatwa, agar hewan seperti bekantan tetap aman.',
            'Mencegah kebakaran lahan juga sangat penting, yaitu dengan tidak membakar lahan untuk membuka kebun dan menjaga agar gambut tetap basah. Masyarakat dapat memanfaatkan lahan basah secara bijak, misalnya dengan membuat kerajinan purun tanpa merusak rawa.',
            'Pendidikan lingkungan membantu semua orang memahami pentingnya lahan basah. Dengan memahami manfaatnya, kita akan lebih peduli. Kamu bisa mulai dengan belajar, mengajak keluarga dan teman menjaga kebersihan sungai, dan ikut kegiatan bersih-bersih lingkungan.'
        ],
        'poin' => [
            'Tidak membuang sampah ke sungai dan rawa.',
            'Menjaga tumbuhan di sekitar kawasan perairan.',
            'Melakukan penanaman kembali vegetasi yang sesuai.',
            'Menghindari pembakaran lahan.',
            'Menggunakan sumber daya alam secara bijak.',
            'Meningkatkan kesadaran masyarakat melalui pendidikan lingkungan.',
            // DITAMBAH
            'Ikut kegiatan kerja bakti membersihkan sungai di lingkungan sekitar.',
            'Menanam mangrove di kawasan pesisir yang rusak.',
            'Mendukung perlindungan satwa seperti bekantan dan habitatnya.',
            'Mengajak keluarga dan teman untuk ikut peduli lingkungan.'
        ],
        'tahukah' => 'Tindakan kecil seperti membuang sampah pada tempatnya, jika dilakukan oleh banyak orang, memberi dampak besar bagi kebersihan sungai dan rawa.'
    ]
];

$kuis = [
    [
        'soal' => 'Apa yang dimaksud dengan lahan basah?',
        'pilihan' => [
            'Wilayah yang selalu tertutup bangunan',
            'Wilayah yang tanahnya tergenang atau jenuh air',
            'Wilayah yang hanya terdiri dari pegunungan',
            'Wilayah yang tidak memiliki tumbuhan'
        ],
        'jawaban' => 1
    ],
    [
        'soal' => 'Salah satu ciri utama lahan basah adalah ...',
        'pilihan' => [
            'Memiliki kondisi tanah yang kering sepanjang tahun',
            'Tidak memiliki sumber air',
            'Dipengaruhi oleh keberadaan air',
            'Selalu berada di daerah perkotaan'
        ],
        'jawaban' => 2
    ],
    [
        'soal' => 'Berikut yang termasuk contoh lahan basah adalah ...',
        'pilihan' => [
            'Rawa dan gambut',
            'Gurun pasir',
            'Padang pasir',
            'Pegunungan batu'
        ],
        'jawaban' => 0
    ],
    [
        'soal' => 'Salah satu wilayah lahan basah yang terkenal di Kalimantan Selatan adalah ...',
        'pilihan' => [
            'Gurun Sahara',
            'Pegunungan Himalaya',
            'Rawa dan kawasan sungai di Kalimantan Selatan',
            'Padang rumput Afrika'
        ],
        'jawaban' => 2
    ],
    [
        'soal' => 'Tumbuhan purun banyak ditemukan di lingkungan ...',
        'pilihan' => [
            'Gurun pasir',
            'Rawa',
            'Puncak gunung',
            'Pantai berbatu kering'
        ],
        'jawaban' => 1
    ],
    [
        'soal' => 'Purun oleh masyarakat Kalimantan Selatan dapat dimanfaatkan untuk membuat ...',
        'pilihan' => [
            'Kerajinan anyaman',
            'Bahan bakar kendaraan',
            'Peralatan elektronik',
            'Bahan bangunan beton'
        ],
        'jawaban' => 0
    ],
    [
        'soal' => 'Hewan khas Kalimantan yang hidup di sekitar kawasan hutan dan sungai adalah ...',
        'pilihan' => [
            'Beruang kutub',
            'Bekantan',
            'Unta',
            'Penguin'
        ],
        'jawaban' => 1
    ],
    [
        'soal' => 'Salah satu manfaat lahan basah bagi lingkungan adalah ...',
        'pilihan' => [
            'Mempercepat kekeringan',
            'Mengurangi seluruh sumber air',
            'Membantu menyimpan dan mengatur air',
            'Meningkatkan pencemaran'
        ],
        'jawaban' => 2
    ],
    [
        'soal' => 'Kegiatan masyarakat yang memanfaatkan lahan basah untuk memenuhi kebutuhan pangan adalah ...',
        'pilihan' => [
            'Bertani dan perikanan',
            'Menambang di gurun',
            'Berburu di padang pasir',
            'Membangun gedung pencakar langit'
        ],
        'jawaban' => 0
    ],
    [
        'soal' => 'Salah satu ancaman terhadap ekosistem lahan basah adalah ...',
        'pilihan' => [
            'Penanaman kembali tumbuhan',
            'Pembuangan sampah ke sungai',
            'Perlindungan habitat',
            'Pengelolaan lingkungan'
        ],
        'jawaban' => 1
    ],
    [
        'soal' => 'Mengapa lahan basah penting bagi kehidupan hewan?',
        'pilihan' => [
            'Sebagai tempat mencari makan dan berkembang biak',
            'Sebagai tempat membuang limbah',
            'Karena tidak memiliki air',
            'Karena tidak memiliki tumbuhan'
        ],
        'jawaban' => 0
    ],
    [
        'soal' => 'Salah satu contoh pemanfaatan lahan basah di Kalimantan Selatan adalah ...',
        'pilihan' => [
            'Pertanian padi di kawasan rawa',
            'Pertambangan es',
            'Peternakan unta di gurun',
            'Perkebunan kaktus'
        ],
        'jawaban' => 0
    ],
    [
        'soal' => 'Ekosistem gambut memiliki karakteristik berupa ...',
        'pilihan' => [
            'Tanah yang terbentuk dari penumpukan bahan organik',
            'Tanah yang seluruhnya terdiri dari batuan',
            'Tanah yang tidak mengandung bahan organik',
            'Tanah yang selalu berada di gurun'
        ],
        'jawaban' => 0
    ],
    [
        'soal' => 'Apa dampak kerusakan lahan basah terhadap lingkungan?',
        'pilihan' => [
            'Habitat hewan semakin terjaga',
            'Keseimbangan ekosistem dapat terganggu',
            'Kualitas air selalu meningkat',
            'Keanekaragaman hayati bertambah'
        ],
        'jawaban' => 1
    ],
    [
        'soal' => 'Salah satu cara menjaga kelestarian lahan basah adalah ...',
        'pilihan' => [
            'Membuang limbah ke rawa',
            'Menebang seluruh tumbuhan',
            'Menjaga kebersihan sungai dan rawa',
            'Mengeringkan semua kawasan rawa'
        ],
        'jawaban' => 2
    ],
    [
        'soal' => 'Mengapa tumbuhan di lahan basah perlu dilestarikan?',
        'pilihan' => [
            'Karena tumbuhan membantu menjaga keseimbangan ekosistem',
            'Karena tumbuhan menyebabkan semua air tercemar',
            'Karena tumbuhan tidak memiliki manfaat',
            'Karena tumbuhan menghambat kehidupan hewan'
        ],
        'jawaban' => 0
    ],
    [
        'soal' => 'Kegiatan perikanan di kawasan lahan basah memberikan manfaat berupa ...',
        'pilihan' => [
            'Mengurangi sumber pangan',
            'Menyediakan sumber protein bagi masyarakat',
            'Menghilangkan seluruh habitat ikan',
            'Meningkatkan kekeringan'
        ],
        'jawaban' => 1
    ],
    [
        'soal' => 'Apa yang sebaiknya dilakukan ketika melihat sampah di sekitar sungai?',
        'pilihan' => [
            'Membuangnya kembali ke sungai',
            'Membiarkannya menumpuk',
            'Mengumpulkan dan membuangnya pada tempat sampah',
            'Mendorongnya ke kawasan rawa'
        ],
        'jawaban' => 2
    ],
    [
        'soal' => 'Keanekaragaman hayati di lahan basah menunjukkan adanya ...',
        'pilihan' => [
            'Berbagai jenis makhluk hidup dalam suatu ekosistem',
            'Satu jenis tumbuhan saja',
            'Tidak adanya kehidupan hewan',
            'Lingkungan tanpa sumber air'
        ],
        'jawaban' => 0
    ],
    [
        'soal' => 'Siapa yang memiliki peran dalam menjaga kelestarian lahan basah?',
        'pilihan' => [
            'Hanya pemerintah',
            'Hanya masyarakat sekitar',
            'Hanya pelajar',
            'Semua pihak, termasuk pemerintah dan masyarakat'
        ],
        'jawaban' => 3
    ]
];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Wetland Education - Lahan Basah Kalimantan Selatan</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header class="header">
    <div class="logo">
        <span>🌿</span> Wetland Education
    </div>

    <button class="menu-toggle" id="menuToggle">☰</button>

    <nav id="navbar">
        <a href="index.php?page=beranda">Beranda</a>
        <a href="index.php?page=pengertian">Pengertian</a>
        <a href="index.php?page=jenis">Jenis</a>
        <a href="index.php?page=persebaran">Persebaran</a>
        <a href="index.php?page=flora">Flora</a>
        <a href="index.php?page=fauna">Fauna</a>
        <a href="index.php?page=manfaat">Manfaat</a>
        <a href="index.php?page=kuis">Kuis</a>
        <a href="index.php?page=tentang">Tentang</a>
    </nav>
</header>

<main>

<?php if ($page == 'beranda'): ?>

    <section class="hero">
        <div class="hero-content">
            <p class="eyebrow">MEDIA PEMBELAJARAN LINGKUNGAN</p>
            <h1>Mengenal Ekosistem Lahan Basah Kalimantan Selatan</h1>
            <p>
                Kenali kekayaan alam lahan basah, mulai dari rawa,
                sungai, flora, fauna, hingga manfaatnya bagi kehidupan.
            </p>
            <a href="#materi" class="btn">Mulai Belajar</a>
        </div>
    </section>

    <section class="intro">
        <p class="eyebrow">SELAMAT DATANG</p>
        <h2>Belajar Mengenal Lahan Basah</h2>
        <p>
            Website ini merupakan media pembelajaran untuk mengenal
            lingkungan lahan basah, khususnya ekosistem yang terdapat
            di Kalimantan Selatan. Melalui materi dan kuis interaktif,
            siswa dapat mempelajari kekayaan alam serta pentingnya
            menjaga kelestarian lingkungan.
        </p>
    </section>

    <section class="materi-section" id="materi">
        <div class="section-heading">
            <p class="eyebrow">MATERI PEMBELAJARAN</p>
            <h2>Jelajahi Materi</h2>
            <p>Pilih materi yang ingin kamu pelajari.</p>
        </div>

        <div class="materi-grid">
            <?php foreach ($materi as $key => $item): ?>
                <!-- DIUBAH: dari <a> menjadi <div> supaya kartu tidak bisa diklik -->
                <div class="materi-card">
                    <img src="<?= htmlspecialchars($item['gambar']) ?>"
                         alt="<?= htmlspecialchars($item['judul']) ?>">
                    <div class="card-content">
                        <h3><?= htmlspecialchars($item['judul']) ?></h3>
                        <!-- DIUBAH: tulisan menjadi tombol, hanya tombol ini yang membuka halaman -->
                        <a href="index.php?page=<?= $key ?>" class="btn materi-btn">Pelajari Materi →</a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="callout">
        <h2>Sudah Memahami Materinya?</h2>
        <p>Uji pengetahuanmu melalui kuis interaktif tentang lahan basah.</p>
        <a href="index.php?page=kuis" class="btn">Kerjakan Kuis</a>
    </section>

<?php elseif (isset($materi[$page])): ?>

    <section class="page-banner">
        <p class="eyebrow">MATERI PEMBELAJARAN</p>
        <h1><?= htmlspecialchars($materi[$page]['judul']) ?></h1>
    </section>

    <section class="detail-container">
        <img class="detail-image"
             src="<?= htmlspecialchars($materi[$page]['gambar']) ?>"
             alt="<?= htmlspecialchars($materi[$page]['judul']) ?>">

        <div class="detail-content">
            <h2><?= htmlspecialchars($materi[$page]['judul']) ?></h2>

            <p><?= htmlspecialchars($materi[$page]['isi']) ?></p>

            <!-- DITAMBAH: paragraf penjelasan tambahan -->
            <?php if (!empty($materi[$page]['paragraf'])): ?>
                <?php foreach ($materi[$page]['paragraf'] as $paragraf): ?>
                    <p><?= htmlspecialchars($paragraf) ?></p>
                <?php endforeach; ?>
            <?php endif; ?>

            <h3>Hal-Hal yang Perlu Diketahui</h3>

            <ul>
                <?php foreach ($materi[$page]['poin'] as $poin): ?>
                    <li><?= htmlspecialchars($poin) ?></li>
                <?php endforeach; ?>
            </ul>

            <!-- DITAMBAH: kotak fakta menarik -->
            <?php if (!empty($materi[$page]['tahukah'])): ?>
                <div class="tahukah">
                    <h4>💡 Tahukah Kamu?</h4>
                    <p><?= htmlspecialchars($materi[$page]['tahukah']) ?></p>
                </div>
            <?php endif; ?>

            <a href="index.php?page=beranda" class="btn">← Kembali ke Beranda</a>
        </div>
    </section>

<?php elseif ($page == 'kuis'): ?>

    <section class="page-banner">
        <p class="eyebrow">UJI PEMAHAMAN</p>
        <h1>Kuis Lahan Basah</h1>
        <p>Jawab 20 soal, lalu lihat hasilnya di akhir.</p>
    </section>

    <section class="quiz-container">

        <h2 id="stageInfo">Tahap 1 dari 4</h2>
        <p id="questionInfo">Soal 1 dari 20</p>

        <?php foreach ($kuis as $index => $soal): ?>

            <div class="question <?= $index == 0 ? 'active-question' : 'hidden-question' ?>"
                 data-answer="<?= $soal['jawaban'] ?>">

                <h3>
                    <?= ($index + 1) . '. ' . htmlspecialchars($soal['soal']) ?>
                </h3>

                <?php foreach ($soal['pilihan'] as $pilihanIndex => $pilihan): ?>

                    <label class="option">
                        <input
                            type="radio"
                            name="soal<?= $index ?>"
                            value="<?= $pilihanIndex ?>"
                            onchange="periksaJawaban(this)"
                        >
                        <?= htmlspecialchars($pilihan) ?>
                    </label>

                <?php endforeach; ?>

                <p class="feedback"></p>

                <button
                    type="button"
                    class="btn next-button"
                    disabled
                    onclick="lanjutSoal(this)">
                    <?= $index == count($kuis) - 1 ? 'Lihat Hasil' : 'Next →' ?>
                </button>
            </div>

        <?php endforeach; ?>

        <div id="quizResult" class="quiz-result"></div>

    </section>

<?php elseif ($page == 'tentang'): ?>

    <section class="page-banner">
        <p class="eyebrow">TENTANG WEBSITE</p>
        <h1>Wetland Education</h1>
    </section>

    <section class="detail-content about">
        <h2>Media Pembelajaran Lingkungan Lahan Basah</h2>
        <p>
            Wetland Education merupakan website pembelajaran yang
            dirancang untuk memberikan informasi mengenai ekosistem
            lahan basah, khususnya di Kalimantan Selatan.
        </p>

        <p>
            Website ini ditujukan untuk siswa SMP kelas VII sebagai
            media pendukung pembelajaran tentang lingkungan dan
            ekosistem. Materi disajikan dalam bentuk bacaan sederhana
            yang dilengkapi dengan kuis interaktif.
        </p>

        <h3>Tujuan Website</h3>
        <ul>
            <li>Memberikan pengetahuan tentang lingkungan lahan basah.</li>
            <li>Mengenalkan flora dan fauna lahan basah Kalimantan Selatan.</li>
            <li>Meningkatkan kepedulian terhadap kelestarian lingkungan.</li>
            <li>Mengajak siswa belajar melalui media digital interaktif.</li>
        </ul>

        <a href="index.php?page=beranda" class="btn">Kembali ke Beranda</a>
    </section>

<?php else: ?>

    <section class="not-found">
        <h1>Halaman Tidak Ditemukan</h1>
        <p>Maaf, materi yang kamu cari tidak tersedia.</p>
        <a href="index.php?page=beranda" class="btn">Kembali ke Beranda</a>
    </section>

<?php endif; ?>

</main>

<footer>
    <h3>🌿 Wetland Education</h3>
    <p>Media Pembelajaran Lingkungan Lahan Basah Kalimantan Selatan</p>
    <p>© 2026 Wetland Education</p>
</footer>

<script>
const quizData = <?= json_encode(array_column($kuis, 'jawaban')) ?>;
</script>
<script src="script.js"></script>

</body>
</html>