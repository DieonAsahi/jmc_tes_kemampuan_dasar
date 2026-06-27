<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "master_data".
 *
 * @property int $id
 * @property string|null $nama
 * @property string|null $tipe
 *
 * @property Pegawai[] $pegawais
 * @property Pegawai[] $pegawais0
 */
class MasterData extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'master_data';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['nama', 'tipe'], 'default', 'value' => null],
            [['nama'], 'string', 'max' => 100],
            [['tipe'], 'string', 'max' => 50],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'nama' => 'Nama',
            'tipe' => 'Tipe',
        ];
    }

    /**
     * Gets query for [[Pegawais]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPegawais()
    {
        return $this->hasMany(Pegawai::class, ['id_departemen' => 'id']);
    }

    /**
     * Gets query for [[Pegawais0]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPegawais0()
    {
        return $this->hasMany(Pegawai::class, ['id_jabatan' => 'id']);
    }

}
