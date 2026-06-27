<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "pegawai_pendidikan".
 *
 * @property int $id
 * @property int|null $id_pegawai
 * @property string|null $tingkat_pendidikan
 * @property string|null $nama_sekolah
 * @property string|null $tahun_lulus
 *
 * @property Pegawai $pegawai
 */
class PegawaiPendidikan extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'pegawai_pendidikan';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_pegawai', 'tingkat_pendidikan', 'nama_sekolah', 'tahun_lulus'], 'default', 'value' => null],
            [['id_pegawai'], 'integer'],
            [['tahun_lulus'], 'safe'],
            [['tingkat_pendidikan'], 'string', 'max' => 50],
            [['nama_sekolah'], 'string', 'max' => 255],
            [['id_pegawai'], 'exist', 'skipOnError' => true, 'targetClass' => Pegawai::class, 'targetAttribute' => ['id_pegawai' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'id_pegawai' => 'Id Pegawai',
            'tingkat_pendidikan' => 'Tingkat Pendidikan',
            'nama_sekolah' => 'Nama Sekolah',
            'tahun_lulus' => 'Tahun Lulus',
        ];
    }

    /**
     * Gets query for [[Pegawai]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPegawai()
    {
        return $this->hasOne(Pegawai::class, ['id' => 'id_pegawai']);
    }

}
