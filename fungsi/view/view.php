<?php
/*
* PROSES TAMPIL
*/
class view
{
    protected $db;
    public function __construct($db)
    {
        $this->db = $db;
    }

    public function member()
    {
        $sql = "select member.*, login.*
                from member inner join login on member.id_member = login.id_member";
        $row = $this->db->prepare($sql);
        $row->execute();
        $hasil = $row->fetchAll();
        return $hasil;
    }

    public function member_edit($id)
    {
        $sql = "select member.*, login.*
                from member inner join login on member.id_member = login.id_member
                where member.id_member= ?";
        $row = $this->db->prepare($sql);
        $row->execute(array($id));
        $hasil = $row->fetch();
        return $hasil;
    }

    public function toko()
    {
        $sql = "select*from toko where id_toko='1'";
        $row = $this->db->prepare($sql);
        $row->execute();
        $hasil = $row->fetch();
        return $hasil;
    }

    public function kategori()
    {
        $sql = "select*from kategori";
        $row = $this->db->prepare($sql);
        $row->execute();
        $hasil = $row->fetchAll();
        return $hasil;
    }

    public function barang()
    {
        $sql = "select barang.*, kategori.id_kategori, kategori.nama_kategori
                from barang inner join kategori on barang.id_kategori = kategori.id_kategori 
                ORDER BY id DESC";
        $row = $this->db->prepare($sql);
        $row->execute();
        $hasil = $row->fetchAll();
        return $hasil;
    }

    public function barang_stok()
    {
        $sql = "select barang.*, kategori.id_kategori, kategori.nama_kategori
                from barang inner join kategori on barang.id_kategori = kategori.id_kategori 
                where stok <= 3 
                ORDER BY id DESC";
        $row = $this->db->prepare($sql);
        $row->execute();
        $hasil = $row->fetchAll();
        return $hasil;
    }

    public function barang_edit($id)
    {
        $sql = "select barang.*, kategori.id_kategori, kategori.nama_kategori
                from barang inner join kategori on barang.id_kategori = kategori.id_kategori
                where id_barang=?";
        $row = $this->db->prepare($sql);
        $row->execute(array($id));
        $hasil = $row->fetch();
        return $hasil;
    }

    public function barang_cari($cari)
    {
        $sql = "select barang.*, kategori.id_kategori, kategori.nama_kategori
                from barang inner join kategori on barang.id_kategori = kategori.id_kategori
                where id_barang like '%$cari%' or nama_barang like '%$cari%' or merk like '%$cari%'";
        $row = $this->db->prepare($sql);
        $row->execute();
        $hasil = $row->fetchAll();
        return $hasil;
    }

    public function barang_id()
    {
        $sql = 'SELECT * FROM barang ORDER BY id DESC';
        $row = $this->db->prepare($sql);
        $row->execute();
        $hasil = $row->fetch();

        $urut = substr($hasil['id_barang'], 2, 3);
        $tambah = (int) $urut + 1;
        if (strlen($tambah) == 1) {
            $format = 'BR00' . $tambah . '';
        } elseif (strlen($tambah) == 2) {
            $format = 'BR0' . $tambah . '';
        } else {
            $ex = explode('BR', $hasil['id_barang']);
            $no = (int) $ex[1] + 1;
            $format = 'BR' . $no . '';
        }
        return $format;
    }

    public function kategori_edit($id)
    {
        $sql = "select*from kategori where id_kategori=?";
        $row = $this->db->prepare($sql);
        $row->execute(array($id));
        $hasil = $row->fetch();
        return $hasil;
    }

    public function kategori_row()
    {
        $sql = "select*from kategori";
        $row = $this->db->prepare($sql);
        $row->execute();
        $hasil = $row->rowCount();
        return $hasil;
    }

    public function barang_row()
    {
        $sql = "select*from barang";
        $row = $this->db->prepare($sql);
        $row->execute();
        $hasil = $row->rowCount();
        return $hasil;
    }

    public function barang_stok_row()
    {
        $sql = "SELECT SUM(stok) as jml FROM barang";
        $row = $this->db->prepare($sql);
        $row->execute();
        $hasil = $row->fetch();
        return $hasil;
    }

    public function barang_beli_row()
    {
        $sql = "SELECT SUM(harga_beli) as beli FROM barang";
        $row = $this->db->prepare($sql);
        $row->execute();
        $hasil = $row->fetch();
        return $hasil;
    }

    public function jual_row()
    {
        $sql = "SELECT SUM(jumlah) as stok FROM nota";
        $row = $this->db->prepare($sql);
        $row->execute();
        $hasil = $row->fetch();
        return $hasil;
    }

    public function get_all_kasir()
    {
        $sql = "SELECT DISTINCT member.id_member, member.nm_member 
                FROM member 
                JOIN nota ON member.id_member = nota.id_member
                ORDER BY member.nm_member";
        $row = $this->db->prepare($sql);
        $row->execute();
        return $row->fetchAll();
    }

    public function periode_jual($periode, $kasir = null)
    {
        $sql = "SELECT nota.* , barang.id_barang, barang.nama_barang, barang.harga_beli, member.id_member,
                member.nm_member from nota 
                left join barang on barang.id_barang=nota.id_barang 
                left join member on member.id_member=nota.id_member 
                WHERE nota.periode = ?";

        $params = array($periode);

        if ($kasir !== null) {
            $sql .= " AND nota.id_member = ?";
            $params[] = $kasir;
        }

        $sql .= " ORDER BY id_nota ASC";

        $row = $this->db->prepare($sql);
        $row->execute($params);
        return $row->fetchAll();
    }

    public function hari_jual($hari, $kasir = null)
    {
        $ex = explode('-', $hari);
        $monthNum  = $ex[1];
        $monthName = date('F', mktime(0, 0, 0, $monthNum, 10));
        if ($ex[2] > 9) {
            $tgl = $ex[2];
        } else {
            $tgl1 = explode('0', $ex[2]);
            $tgl = $tgl1[1];
        }
        $cek = $tgl . ' ' . $monthName . ' ' . $ex[0];
        $param = "%{$cek}%";

        $sql = "SELECT nota.* , barang.id_barang, barang.nama_barang,  barang.harga_beli, member.id_member,
                member.nm_member from nota 
                left join barang on barang.id_barang=nota.id_barang 
                left join member on member.id_member=nota.id_member 
                WHERE nota.tanggal_input LIKE ?";

        $params = array($param);

        if ($kasir !== null) {
            $sql .= " AND nota.id_member = ?";
            $params[] = $kasir;
        }

        $sql .= " ORDER BY id_nota ASC";

        $row = $this->db->prepare($sql);
        $row->execute($params);
        return $row->fetchAll();
    }
    public function penjualan($kasir = null)
    {
        $sql = "SELECT penjualan.*, barang.id_barang, barang.nama_barang, barang.harga_beli, member.id_member,
            member.nm_member 
            FROM penjualan 
            LEFT JOIN barang ON barang.id_barang=penjualan.id_barang 
            LEFT JOIN member ON member.id_member=penjualan.id_member
            ORDER BY id_penjualan";
        $row = $this->db->prepare($sql);
        $row->execute();
        $hasil = $row->fetchAll();
        return $hasil;
    }

    public function jual()
    {
        $sql = "SELECT penjualan.*, barang.id_barang, barang.nama_barang, barang.harga_beli, member.id_member,
            member.nm_member 
            FROM penjualan 
            LEFT JOIN barang ON barang.id_barang=penjualan.id_barang 
            LEFT JOIN member ON member.id_member=penjualan.id_member
            ORDER BY id_penjualan";
        $row = $this->db->prepare($sql);
        $row->execute();
        return $row->fetchAll();
    }


    public function jumlah()
    {
        $sql = "SELECT SUM(total) as bayar FROM penjualan";
        $row = $this->db->prepare($sql);
        $row->execute();
        return $row->fetch();
    }

    public function jasa_id()
    {
        $sql = 'SELECT * FROM jasa ORDER BY id DESC LIMIT 1';
        $row = $this->db->prepare($sql);
        $row->execute();
        $hasil = $row->fetch();

        if ($hasil && isset($hasil['id_jasa'])) {
            $urut = substr($hasil['id_jasa'], 2, 3);
            $tambah = (int)$urut + 1;

            if (strlen($tambah) == 1) {
                $format = 'JS00' . $tambah;
            } elseif (strlen($tambah) == 2) {
                $format = 'JS0' . $tambah;
            } else {
                $ex = explode('JS', $hasil['id_jasa']);
                $no = (int)$ex[1] + 1;
                $format = 'JS' . $no;
            }
        } else {
            // Jika belum ada data sama sekali
            $format = 'JS001';
        }

        return $format;
    }


    public function periode_jasa($periode, $kasir = null)
    {
        list($bulan, $tahun) = explode('-', $periode);
        $sql = "SELECT j.*, m.nm_member 
                FROM jasa j
                LEFT JOIN member m ON j.id_member = m.id_member
                WHERE MONTH(STR_TO_DATE(j.tgl_input, '%d %M %Y')) = ? 
                AND YEAR(STR_TO_DATE(j.tgl_input, '%d %M %Y')) = ?";

        $params = array($bulan, $tahun);

        if ($kasir !== null) {
            $sql .= " AND j.id_member = ?";
            $params[] = $kasir;
        }

        $sql .= " ORDER BY j.id_jasa ASC";

        $row = $this->db->prepare($sql);
        $row->execute($params);
        return $row->fetchAll();
    }

    public function hari_jasa($hari, $kasir = null)
    {
        $sql = "SELECT j.*, m.nm_member 
                FROM jasa j
                LEFT JOIN member m ON j.id_member = m.id_member
                WHERE DATE(STR_TO_DATE(j.tgl_input, '%d %M %Y, %H:%i')) = ?";

        $params = array($hari);

        if ($kasir !== null) {
            $sql .= " AND j.id_member = ?";
            $params[] = $kasir;
        }

        $sql .= " ORDER BY j.id_jasa ASC";

        $row = $this->db->prepare($sql);
        $row->execute($params);
        return $row->fetchAll();
    }

    public function jasa()
    {
        $sql = "SELECT j.*, m.nm_member 
                FROM jasa j
                LEFT JOIN member m ON j.id_member = m.id_member
                ORDER BY j.id_jasa DESC";
        $row = $this->db->prepare($sql);
        $row->execute();
        return $row->fetchAll();
    }

    // Ambil semua pengeluaran
    public function pengeluaran1($kasir = null)
    {
        $sql = "SELECT p.*, m.nm_member 
            FROM pengeluaran p
            LEFT JOIN member m ON m.id_member = p.id_member";

        if ($kasir !== null) {
            $sql .= " WHERE p.id_member = ?";
        }

        $sql .= " ORDER BY p.id_pengeluaran DESC";

        $row = $this->db->prepare($sql);
        $kasir !== null ? $row->execute(array($kasir)) : $row->execute();
        return $row->fetchAll();
    }

    public function periode_pengeluaran($periode, $kasir = null)
    {
        list($bulan, $tahun) = explode('-', $periode);
        $sql = "SELECT p.*, m.nm_member 
            FROM pengeluaran p
            LEFT JOIN member m ON m.id_member = p.id_member
            WHERE MONTH(STR_TO_DATE(p.tgl_input, '%d %M %Y')) = ? 
            AND YEAR(STR_TO_DATE(p.tgl_input, '%d %M %Y')) = ?";

        if ($kasir !== null) {
            $sql .= " AND p.id_member = ?";
        }

        $sql .= " ORDER BY p.id_pengeluaran ASC";

        $row = $this->db->prepare($sql);
        $params = array($bulan, $tahun);
        if ($kasir !== null) {
            $params[] = $kasir;
        }
        $row->execute($params);
        return $row->fetchAll();
    }

    public function hari_pengeluaran($hari, $kasir = null)
    {
        $sql = "SELECT p.*, m.nm_member 
            FROM pengeluaran p
            LEFT JOIN member m ON m.id_member = p.id_member
            WHERE DATE(STR_TO_DATE(p.tgl_input, '%d %M %Y, %H:%i')) = ?";

        if ($kasir !== null) {
            $sql .= " AND p.id_member = ?";
        }

        $sql .= " ORDER BY p.id_pengeluaran ASC";

        $row = $this->db->prepare($sql);
        $params = array($hari);
        if ($kasir !== null) {
            $params[] = $kasir;
        }
        $row->execute($params);
        return $row->fetchAll();
    }


    public function pengeluaran()
    {
        $sql = "SELECT p.*, m.nm_member 
            FROM pengeluaran p
            LEFT JOIN member m ON p.id_member = m.id_member
            ORDER BY p.id_pengeluaran DESC";
        $row = $this->db->prepare($sql);
        $row->execute();
        return $row->fetchAll();
    }

    public function pengeluaran_id()
    {
        $sql = 'SELECT * FROM pengeluaran ORDER BY id DESC LIMIT 1';
        $row = $this->db->prepare($sql);
        $row->execute();
        $hasil = $row->fetch();

        if ($hasil && isset($hasil['id_pengeluaran'])) {
            $urut = substr($hasil['id_pengeluaran'], 2, 3);
            $tambah = (int)$urut + 1;

            if (strlen($tambah) == 1) {
                $format = 'PR00' . $tambah;
            } elseif (strlen($tambah) == 2) {
                $format = 'PR0' . $tambah;
            } else {
                $ex = explode('PR', $hasil['id_pengeluaran']);
                $no = (int)$ex[1] + 1;
                $format = 'PR' . $no;
            }
        } else {
            // Jika belum ada data sama sekali
            $format = 'PR001';
        }

        return $format;
    }
    public function pengeluaran_cari($cari)
    {
        $sql = "select*from pengeluaran
            where id_pengeluaran like '%$cari%' or nama_pengeluaran like '%$cari%' or merk like '%$cari%'";
        $row = $this->db->prepare($sql);
        $row->execute();
        $hasil = $row->fetchAll();
        return $hasil;
    }
}
