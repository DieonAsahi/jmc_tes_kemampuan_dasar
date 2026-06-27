<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "role_permission".
 *
 * @property int $id
 * @property int|null $id_role
 * @property string|null $modul_fitur
 * @property int|null $akses
 * @property int|null $create
 * @property string|null $read
 * @property string|null $update
 * @property string|null $delete
 *
 * @property UserRole $role
 */
class RolePermission extends \yii\db\ActiveRecord
{

    /**
     * ENUM field values
     */
    const READ_ALL = 'All';
    const READ_OWN = 'Own';
    const READ_NO = 'No';
    const UPDATE_ALL = 'All';
    const UPDATE_OWN = 'Own';
    const UPDATE_NO = 'No';
    const DELETE_ALL = 'All';
    const DELETE_OWN = 'Own';
    const DELETE_NO = 'No';

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'role_permission';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_role', 'modul_fitur'], 'default', 'value' => null],
            [['create'], 'default', 'value' => 0],
            [['delete'], 'default', 'value' => 'No'],
            [['id_role', 'akses', 'create'], 'integer'],
            [['read', 'update', 'delete'], 'string'],
            [['modul_fitur'], 'string', 'max' => 100],
            ['read', 'in', 'range' => array_keys(self::optsRead())],
            ['update', 'in', 'range' => array_keys(self::optsUpdate())],
            ['delete', 'in', 'range' => array_keys(self::optsDelete())],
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
            'modul_fitur' => 'Modul Fitur',
            'akses' => 'Akses',
            'create' => 'Create',
            'read' => 'Read',
            'update' => 'Update',
            'delete' => 'Delete',
        ];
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


    /**
     * column read ENUM value labels
     * @return string[]
     */
    public static function optsRead()
    {
        return [
            self::READ_ALL => 'All',
            self::READ_OWN => 'Own',
            self::READ_NO => 'No',
        ];
    }

    /**
     * column update ENUM value labels
     * @return string[]
     */
    public static function optsUpdate()
    {
        return [
            self::UPDATE_ALL => 'All',
            self::UPDATE_OWN => 'Own',
            self::UPDATE_NO => 'No',
        ];
    }

    /**
     * column delete ENUM value labels
     * @return string[]
     */
    public static function optsDelete()
    {
        return [
            self::DELETE_ALL => 'All',
            self::DELETE_OWN => 'Own',
            self::DELETE_NO => 'No',
        ];
    }

    /**
     * @return string
     */
    public function displayRead()
    {
        return self::optsRead()[$this->read];
    }

    /**
     * @return bool
     */
    public function isReadAll()
    {
        return $this->read === self::READ_ALL;
    }

    public function setReadToAll()
    {
        $this->read = self::READ_ALL;
    }

    /**
     * @return bool
     */
    public function isReadOwn()
    {
        return $this->read === self::READ_OWN;
    }

    public function setReadToOwn()
    {
        $this->read = self::READ_OWN;
    }

    /**
     * @return bool
     */
    public function isReadNo()
    {
        return $this->read === self::READ_NO;
    }

    public function setReadToNo()
    {
        $this->read = self::READ_NO;
    }

    /**
     * @return string
     */
    public function displayUpdate()
    {
        return self::optsUpdate()[$this->update];
    }

    /**
     * @return bool
     */
    public function isUpdateAll()
    {
        return $this->update === self::UPDATE_ALL;
    }

    public function setUpdateToAll()
    {
        $this->update = self::UPDATE_ALL;
    }

    /**
     * @return bool
     */
    public function isUpdateOwn()
    {
        return $this->update === self::UPDATE_OWN;
    }

    public function setUpdateToOwn()
    {
        $this->update = self::UPDATE_OWN;
    }

    /**
     * @return bool
     */
    public function isUpdateNo()
    {
        return $this->update === self::UPDATE_NO;
    }

    public function setUpdateToNo()
    {
        $this->update = self::UPDATE_NO;
    }

    /**
     * @return string
     */
    public function displayDelete()
    {
        return self::optsDelete()[$this->delete];
    }

    /**
     * @return bool
     */
    public function isDeleteAll()
    {
        return $this->delete === self::DELETE_ALL;
    }

    public function setDeleteToAll()
    {
        $this->delete = self::DELETE_ALL;
    }

    /**
     * @return bool
     */
    public function isDeleteOwn()
    {
        return $this->delete === self::DELETE_OWN;
    }

    public function setDeleteToOwn()
    {
        $this->delete = self::DELETE_OWN;
    }

    /**
     * @return bool
     */
    public function isDeleteNo()
    {
        return $this->delete === self::DELETE_NO;
    }

    public function setDeleteToNo()
    {
        $this->delete = self::DELETE_NO;
    }
}
