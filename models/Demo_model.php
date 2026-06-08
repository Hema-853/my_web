<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Demo_model extends CI_Model

{
	
	public function __construct(){
		
		parent::__construct();
	}

public function addcategory($data)	{
	$tab='category';
	$this->db->select('*');
	$this->db->where($data);
	$query=$this->db->get('category');
	if($query->num_rows()>0)
	{	
     return array('result'=>FALSE,'msg'=>'Sorry! Data Already Exists','cat'=>'');
	}
	else{
		$a=$this->db->insert('category',$data);
	if($a)
	{   $table='';
		$sno=1;
		$this->db->select('*');
		$query=$this->db->get('category');
		if($query->num_rows() >0){
			
			foreach($query->result() as $row)
			{
			$table.='<tr>';
			$table.='<td class="text-center">'.$sno++.'</td>';
			$table.='<td class="text-left">'.$row->catcode.'</td>';
			$table.='<td class="text-left">'.$row->catdesg.'</td>';
			$table.='<td class="text-left">'.$row->catname.'</td>';
			$table.='<td class="text-center">'.'<button class="btn btn-success cell-fuchsia updatecat" data-target="#catmodal" data-table="'.$tab.'" data-catcode="'.$row->catcode.'" data-catdesg="'.$row->catdesg.'" data-catname="'.$row->catname.'"><strong>EDIT</strong></button>'.'</td>';
			$table.='</tr>';
			}
			
			
			 return array('result'=>TRUE,'msg'=>'New Item Inserted in Category List','cat'=>$table);
		} 
		else{
			return array('result'=>FALSE,'msg'=>'Sorry! Data Not Inserted','cat'=>'');
		}	
	}else{
		
		return array('result'=>FALSE,'msg'=>'Sorry! Data Not Inserted','cat'=>'');
	}
		
	}
	
}
	
	public function additem($data)	{
    $tab='item';
    $this->db->select('*');
	$this->db->where($data);
	$query=$this->db->get('item');
	if($query->num_rows()>0)
	{	
     return array('result'=>FALSE,'msg'=>'Sorry! Data Already Exists','cat'=>'');
	}
	else{
	$a=$this->db->insert('item',$data);
	if($a)
	{   $table='';
		$sno=1;
		$this->db->select('*');
		$query=$this->db->get('item');
		if($query->num_rows() >0){
			
			foreach($query->result() as $row)
			{
			$table.='<tr>';
			$table.='<td class="text-center">'.$sno++.'</td>';
			$table.='<td class="text-left">'.$row->itemcode.'</td>';
			$table.='<td class="text-left">'.$row->itemname.'</td>';
			$table.='<td class="text-left">'.$row->catname.'</td>';
			$table.='<td class="text-center">'.'<button class="btn btn-success cell-fuchsia updateitem" data-target="#itemmodal"  data-table="'.$tab.'" data-itemcode="'.$row->itemcode.'" data-itemname="'.$row->itemname.'" data-catname="'.$row->catname.'"><strong>EDIT</strong></button>'.'</td>';
			$table.='</tr>';
			}
			
			
			 return array('result'=>TRUE,'msg'=>'New Item Inserted in Item List','item'=>$table);
		} 
		else{
			return array('result'=>FALSE,'msg'=>'Sorry! Data Not Inserted','item'=>'');
		}	
	}else{
		
		return array('result'=>FALSE,'msg'=>'Sorry! Data Not Inserted','item'=>'');
	}
    }
	}
 public function update($itemcode,$itemname,$catname,$a,$b,$c,$tab){
         if($tab=='category'){
			 $where=array('catcode'=>$itemcode,'catdesg'=>$itemname,'catname'=>$catname);
			 $data=array('catcode'=>$a,'catdesg'=>$b,'catname'=>$c);
			 $this->db->set($data);
			 $this->db->where($where);
			 $this->db->update($tab);
			 
			 $table='';
			$sno=1;
			$this->db->select('*');
			$query=$this->db->get($tab);
			if($query->num_rows() >0){
			
				foreach($query->result() as $row)
				{
				$table.='<tr>';
				$table.='<td class="text-center">'.$sno++.'</td>';
				$table.='<td class="text-left">'.$row->catcode.'</td>';
				$table.='<td class="text-left">'.$row->catdesg.'</td>';
				$table.='<td class="text-left">'.$row->catname.'</td>';
				$table.='<td class="text-center">'.'<button class="btn btn-success cell-fuchsia updatecat" data-target="#catmodal" data-table="'.$tab.'" data-catcode="'.$row->catcode.'" data-catdesg="'.$row->catdesg.'" data-catname="'.$row->catname.'"><strong>EDIT</strong></button>'.'</td>';
				$table.='</tr>';
				}
			
			
			
		 }
         return array('result'=>TRUE,'msg'=>'Data Updated Category List','cat'=>$table);		 
         }
		 else{
			 
			 $where=array('itemcode'=>$itemcode,'itemname'=>$itemname,'catname'=>$catname);
			 $data=array('itemcode'=>$a,'itemname'=>$b,'catname'=>$c);
			 $this->db->set($data);
			 $this->db->where($where);
			 $this->db->update($tab);
			 
			 $table='';
			$sno=1;
			$this->db->select('*');
			$query=$this->db->get($tab);
			if($query->num_rows() >0){
				
				foreach($query->result() as $row)
				{
				$table.='<tr>';
				$table.='<td class="text-center">'.$sno++.'</td>';
				$table.='<td class="text-left">'.$row->itemcode.'</td>';
				$table.='<td class="text-left">'.$row->itemname.'</td>';
				$table.='<td class="text-left">'.$row->catname.'</td>';
				$table.='<td class="text-center">'.'<button class="btn btn-success cell-fuchsia updateitem" data-target="#itemmodal"  data-table="'.$tab.'" data-itemcode="'.$row->itemcode.'" data-itemname="'.$row->itemname.'" data-catname="'.$row->catname.'"><strong>EDIT</strong></button>'.'</td>';
				$table.='</tr>';
				}
				
				
				 
			} 
			return array('result'=>TRUE,'msg'=>'Data Updated in Item List','item'=>$table);
		 }
		 
	 
 }
  public function del($itemcode,$itemname,$catname,$tab){
         if($tab=='category'){
			 $where=array('catcode'=>$itemcode,'catdesg'=>$itemname,'catname'=>$catname);
			 $this->db->where($where);
			 $this->db->delete($tab);
			 
			$table='';
			$sno=1;
			$this->db->select('*');
			$query=$this->db->get($tab);
			if($query->num_rows() >0){
			
				foreach($query->result() as $row)
				{
				$table.='<tr>';
				$table.='<td class="text-center">'.$sno++.'</td>';
				$table.='<td class="text-left">'.$row->catcode.'</td>';
				$table.='<td class="text-left">'.$row->catdesg.'</td>';
				$table.='<td class="text-left">'.$row->catname.'</td>';
				$table.='<td class="text-center">'.'<button class="btn btn-success cell-fuchsia updatecat" data-target="#catmodal" data-table="'.$tab.'" data-catcode="'.$row->catcode.'" data-catdesg="'.$row->catdesg.'" data-catname="'.$row->catname.'"><strong>EDIT</strong></button>'.'</td>';
				$table.='</tr>';
				}
			
			
			 
		} 
		return array('result'=>TRUE,'msg'=>'Data Deleted from Category List','cat'=>$table);
         }
		 else{
			 
			 $where=array('itemcode'=>$itemcode,'itemname'=>$itemname,'catname'=>$catname);
			 $this->db->where($where);
			 $this->db->delete($tab);
			 
			 $table='';
			$sno=1;
			$this->db->select('*');
			$query=$this->db->get($tab);
			if($query->num_rows() >0){
				
				foreach($query->result() as $row)
				{
				$table.='<tr>';
				$table.='<td class="text-center">'.$sno++.'</td>';
				$table.='<td class="text-left">'.$row->itemcode.'</td>';
				$table.='<td class="text-left">'.$row->itemname.'</td>';
				$table.='<td class="text-left">'.$row->catname.'</td>';
				$table.='<td class="text-center">'.'<button class="btn btn-success cell-fuchsia updateitem" data-target="#itemmodal"  data-table="'.$tab.'" data-itemcode="'.$row->itemcode.'" data-itemname="'.$row->itemname.'" data-catname="'.$row->catname.'"><strong>EDIT</strong></button>'.'</td>';
				$table.='</tr>';
				}
				
				
				 
			} 
			return array('result'=>TRUE,'msg'=>'Data Deleted from Item List','item'=>$table);
		 }
		 
	 
 }
 public function getcatlist(){
	        $table='';
			$sno=1;
			$this->db->select('*');
			$query=$this->db->get('category');
			if($query->num_rows() >0){
			
				foreach($query->result() as $row)
				{
				$table.='<tr>';
				$table.='<td class="text-center">'.$sno++.'</td>';
				$table.='<td class="text-left">'.$row->catcode.'</td>';
				$table.='<td class="text-left">'.$row->catdesg.'</td>';
				$table.='<td class="text-left">'.$row->catname.'</td>';
				$table.='<td class="text-center">'.'<button class="btn btn-success cell-fuchsia updatecat" data-target="#catmodal" data-table="category" data-catcode="'.$row->catcode.'" data-catdesg="'.$row->catdesg.'" data-catname="'.$row->catname.'"><strong>EDIT</strong></button>'.'</td>';
				$table.='</tr>';
				}
			
			
			 return array('result'=>TRUE,'cat'=>$table);
		} 
		else{
			return array('result'=>FALSE,'cat'=>'');
		}
	 
 }
    public function getitemlist(){
	 
	      $table='';
 
			$sno=1;
			$this->db->select('*');
			$query=$this->db->get('item');
			if($query->num_rows() >0){
				
				foreach($query->result() as $row)
				{
				$table.='<tr>';
				$table.='<td class="text-center">'.$sno++.'</td>';
				$table.='<td class="text-left">'.$row->itemcode.'</td>';
				$table.='<td class="text-left">'.$row->itemname.'</td>';
				$table.='<td class="text-left">'.$row->catname.'</td>';
				$table.='<td class="text-center">'.'<button class="btn btn-success cell-fuchsia updateitem" data-target="#itemmodal"  data-table="item" data-itemcode="'.$row->itemcode.'" data-itemname="'.$row->itemname.'" data-catname="'.$row->catname.'"><strong>EDIT</strong></button>'.'</td>';
				$table.='</tr>';
				}
				
				
				 return array('result'=>TRUE,'item'=>$table);
			} 
			else{
				return array('result'=>FALSE,'item'=>'');
			}
	
   }
}
?>