<?php
namespace App\Models;
use CodeIgniter\Model;

class UnitRentModel extends Model
{
    protected $table = 'iatl_unit_rent';
    protected $primarykey = 'id';

    protected $allowedFields = ['id','company_id','building_id','floor_id','unit_id','renter_id','type','rent_month','rent_year','bill_status','total_rent','water_bill','electric_bill','gas_bill','security_bill','utility_bill','other_bill','rent','issue_date','paid_date','created_at','updated_at'];

    public function get_renter_list($companyID,$buildingId){

        // $this->groupBy('iatl_tenant.id');
        $this->select('iatl_tenant.*');
        $this->join('iatl_tenant','iatl_unit_rent.renter_id=iatl_tenant.id','left');
        $this->where('iatl_unit_rent.company_id',$companyID);
        $this->where('iatl_unit_rent.building_id',$buildingId);
        $this->groupBy('iatl_unit_rent.renter_id');
        // $result = $this->findAll();
        // $this->db = \Config\Database::connect();
        $result = $this->findAll();
        // echo $this->db->getLastQuery($result); 
        // die;
        return $result;

    }



}