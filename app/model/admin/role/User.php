<?php
/**
 * 角色与用户关系
 */

namespace app\model\admin\role;

use think\model\Pivot;

class User extends Pivot
{
    protected $name = 'admin_role_user';

}