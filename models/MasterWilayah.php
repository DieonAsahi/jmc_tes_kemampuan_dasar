<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "master_wilayah".
 *
 * @property int $id
 * @property string|null $kecamatan
 * @property string|null $kabupaten
 * @property string|null $provinsi
 *
 * @property Pegawai[] $pegawais
 */
class MasterWilayah extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'master_wilayah';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['kecamatan', 'kabupaten', 'provinsi'], 'default', 'value' => null],
            [['kecamatan', 'kabupaten', 'provinsi'], 'string', 'max' => 100],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'kecamatan' => 'Kecamatan',
            'kabupaten' => 'Kabupaten',
            'provinsi' => 'Provinsi',
        ];
    }

    /**
     * Gets query for [[Pegawais]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPegawais()
    {
        return $this->hasMany(Pegawai::class, ['id_kecamatan' => 'id']);
    }

}
