<?php
namespace App\Models;
use CodeIgniter\Model;

class TenantModel extends Model
{
    protected $table = 'iatl_tenant';
    protected $primarykey = 'id';

    protected $allowedFields = ['id', 'tenant_name', 'email', 'password', 'contact_no', 'address', 'nid_no','building_id', 'floor_id', 'unit_id', 'advance_rent', 'rent_per_rent', 'issue_date','rent_month','rent_year','tenant_status','photo','company_id','created_at','updated_at'];

    public function allTenant($companyID,$buildingId)
    {
        $this->where('iatl_tenant.company_id', $companyID);
        $this->where('iatl_tenant.building_id', $buildingId);
        // $this->where('iatl_units.is_owner', 0);
        $this->select('iatl_tenant.*');
        $result = $this->findAll();
        return $result;

    }

}