<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "user".
 *
 * @property int $id
 * @property int|null $id_role
 * @property int|null $id_pegawai
 * @property string|null $username
 * @property string|null $password_hash
 * @property string|null $nama
 * @property string|null $email
 * @property string|null $last_session
 * @property string|null $last_login
 * @property string|null $updated_at
 * @property string|null $created_at
 * @property int|null $disabled
 *
 * @property Activities[] $activities
 * @property Activities[] $activities0
 * @property Pegawai $pegawai
 * @property UserRole $role
 */
class User extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'user';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_role', 'id_pegawai', 'username', 'password_hash', 'nama', 'email', 'last_session', 'last_login'], 'default', 'value' => null],
            [['disabled'], 'default', 'value' => 0],
            [['id_role', 'id_pegawai', 'disabled'], 'integer'],
            [['last_login', 'updated_at', 'created_at'], 'safe'],
            [['username'], 'string', 'max' => 100],
            [['password_hash', 'nama', 'email', 'last_session'], 'string', 'max' => 255],
            [['username'], 'unique'],
            [['id_pegawai'], 'exist', 'skipOnError' => true, 'targetClass' => Pegawai::class, 'targetAttribute' => ['id_pegawai' => 'id']],
            [['id_role'], 'exist', 'skipOnError' => true, 'targetClass' => UserRole::class, 'targetAttribute' => ['id_role' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'id_role' => 'Id Role',
            'id_pegawai' => 'Id Pegawai',
            'username' => 'Username',
            'password_hash' => 'Password Hash',
            'nama' => 'Nama',
            'email' => 'Email',
            'last_session' => 'Last Session',
            'last_login' => 'Last Login',
            'updated_at' => 'Updated At',
            'created_at' => 'Created At',
            'disabled' => 'Disabled',
        ];
    }

    /**
     * Gets query for [[Activities]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getActivities()
    {
        return $this->hasMany(Activities::class, ['created_by' => 'id']);
    }

    /**
     * Gets query for [[Activities0]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getActivities0()
    {
        return $this->hasMany(Activities::class, ['updated_by' => 'id']);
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

    /**
     * Gets query for [[Role]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getRole()
    {
        return $this->hasOne(UserRole::class, ['id' => 'id_role']);
    }

}
