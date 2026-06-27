<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "pegawai".
 *
 * @property int $id
 * @property string|null $foto_pegawai
 * @property string|null $nip
 * @property string|null $nama_pegawai
 * @property string|null $email
 * @property string|null $nomor_hp
 * @property string|null $tempat_lahir
 * @property int|null $id_kecamatan
 * @property string|null $alamat_lengkap
 * @property int|null $jarak_rumah_kantor
 * @property string|null $tanggal_lahir
 * @property string|null $status_kawin
 * @property int|null $jumlah_anak
 * @property string|null $tanggal_masuk
 * @property int|null $id_jabatan
 * @property int|null $id_departemen
 * @property int|null $usia
 * @property string|null $status
 * @property string|null $created_at
 * @property string|null $updated_at
 *
 * @property MasterData $departemen
 * @property MasterData $jabatan
 * @property MasterWilayah $kecamatan
 * @property PegawaiPendidikan[] $pegawaiPendidikans
 * @property User[] $users
 */
class Pegawai extends \yii\db\ActiveRecord
{

    /**
     * ENUM field values
     */
    const STATUS_KAWIN_KAWIN = 'kawin';
    const STATUS_KAWIN_TIDAK_KAWIN = 'tidak kawin';
    const STATUS_AKTIF = 'Aktif';
    const STATUS_NONAKTIF = 'Nonaktif';

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'pegawai';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['foto_pegawai', 'nip', 'nama_pegawai', 'email', 'nomor_hp', 'tempat_lahir', 'id_kecamatan', 'alamat_lengkap', 'jarak_rumah_kantor', 'tanggal_lahir', 'status_kawin', 'tanggal_masuk', 'id_jabatan', 'id_departemen', 'usia'], 'default', 'value' => null],
            [['jumlah_anak'], 'default', 'value' => 0],
            [['status'], 'default', 'value' => 'Aktif'],
            [['id_kecamatan', 'jarak_rumah_kantor', 'jumlah_anak', 'id_jabatan', 'id_departemen', 'usia'], 'integer'],
            [['alamat_lengkap', 'status_kawin', 'status'], 'string'],
            [['tanggal_lahir', 'tanggal_masuk', 'created_at', 'updated_at'], 'safe'],
            [['foto_pegawai', 'nama_pegawai', 'email'], 'string', 'max' => 255],
            [['nip'], 'string', 'max' => 30],
            [['nomor_hp'], 'string', 'max' => 20],
            [['tempat_lahir'], 'string', 'max' => 100],
            ['status_kawin', 'in', 'range' => array_keys(self::optsStatusKawin())],
            ['status', 'in', 'range' => array_keys(self::optsStatus())],
            [['nip'], 'unique'],
            [['email'], 'unique'],
            [['id_departemen'], 'exist', 'skipOnError' => true, 'targetClass' => MasterData::class, 'targetAttribute' => ['id_departemen' => 'id']],
            [['id_jabatan'], 'exist', 'skipOnError' => true, 'targetClass' => MasterData::class, 'targetAttribute' => ['id_jabatan' => 'id']],
            [['id_kecamatan'], 'exist', 'skipOnError' => true, 'targetClass' => MasterWilayah::class, 'targetAttribute' => ['id_kecamatan' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'foto_pegawai' => 'Foto Pegawai',
            'nip' => 'Nip',
            'nama_pegawai' => 'Nama Pegawai',
            'email' => 'Email',
            'nomor_hp' => 'Nomor Hp',
            'tempat_lahir' => 'Tempat Lahir',
            'id_kecamatan' => 'Id Kecamatan',
            'alamat_lengkap' => 'Alamat Lengkap',
            'jarak_rumah_kantor' => 'Jarak Rumah Kantor',
            'tanggal_lahir' => 'Tanggal Lahir',
            'status_kawin' => 'Status Kawin',
            'jumlah_anak' => 'Jumlah Anak',
            'tanggal_masuk' => 'Tanggal Masuk',
            'id_jabatan' => 'Id Jabatan',
            'id_departemen' => 'Id Departemen',
            'usia' => 'Usia',
            'status' => 'Status',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

    /**
     * Gets query for [[Departemen]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getDepartemen()
    {
        return $this->hasOne(MasterData::class, ['id' => 'id_departemen']);
    }

    /**
     * Gets query for [[Jabatan]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getJabatan()
    {
        return $this->hasOne(MasterData::class, ['id' => 'id_jabatan']);
    }

    /**
     * Gets query for [[Kecamatan]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getKecamatan()
    {
        return $this->hasOne(MasterWilayah::class, ['id' => 'id_kecamatan']);
    }

    /**
     * Gets query for [[PegawaiPendidikans]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPegawaiPendidikans()
    {
        return $this->hasMany(PegawaiPendidikan::class, ['id_pegawai' => 'id']);
    }

    /**
     * Gets query for [[Users]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getUsers()
    {
        return $this->hasMany(User::class, ['id_pegawai' => 'id']);
    }


    /**
     * column status_kawin ENUM value labels
     * @return string[]
     */
    public static function optsStatusKawin()
    {
        return [
            self::STATUS_KAWIN_KAWIN => 'kawin',
            self::STATUS_KAWIN_TIDAK_KAWIN => 'tidak kawin',
        ];
    }

    /**
     * column status ENUM value labels
     * @return string[]
     */
    public static function optsStatus()
    {
        return [
            self::STATUS_AKTIF => 'Aktif',
            self::STATUS_NONAKTIF => 'Nonaktif',
        ];
    }

    /**
     * @return string
     */
    public function displayStatusKawin()
    {
        return self::optsStatusKawin()[$this->status_kawin];
    }

    /**
     * @return bool
     */
    public function isStatusKawinKawin()
    {
        return $this->status_kawin === self::STATUS_KAWIN_KAWIN;
    }

    public function setStatusKawinToKawin()
    {
        $this->status_kawin = self::STATUS_KAWIN_KAWIN;
    }

    /**
     * @return bool
     */
    public function isStatusKawinTidakKawin()
    {
        return $this->status_kawin === self::STATUS_KAWIN_TIDAK_KAWIN;
    }

    public function setStatusKawinToTidakKawin()
    {
        $this->status_kawin = self::STATUS_KAWIN_TIDAK_KAWIN;
    }

    /**
     * @return string
     */
    public function displayStatus()
    {
        return self::optsStatus()[$this->status];
    }

    /**
     * @return bool
     */
    public function isStatusAktif()
    {
        return $this->status === self::STATUS_AKTIF;
    }

    public function setStatusToAktif()
    {
        $this->status = self::STATUS_AKTIF;
    }

    /**
     * @return bool
     */
    public function isStatusNonaktif()
    {
        return $this->status === self::STATUS_NONAKTIF;
    }

    public function setStatusToNonaktif()
    {
        $this->status = self::STATUS_NONAKTIF;
    }
}
