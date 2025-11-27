<?php
/**
 * 菜单与角色关系模型
 */

namespace app\model\admin\menu;

use think\model\Pivot;

class Role extends Pivot
{
    protected $name = 'admin_menu_role';
}