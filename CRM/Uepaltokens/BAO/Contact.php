<?php

class CRM_Uepaltokens_BAO_Contact {
  public function getParoisse($contactId) {
    $sql = "
      select
        c.display_name
      from
        civicrm_relationship r
      inner join
        civicrm_contact c on c.id = r.contact_id_b 
      where
        r.contact_id_a = %1
      and
        r.is_active = 1
      and
        c.contact_type = 'Organization'
      and
        c.contact_sub_type like '%Paroisse%'
      order BY 
        r.relationship_type_id
      limit 0,1     
    ";
    $sqlParams = [1 => [$contactId, 'Integer']];
    $paroisse = CRM_Core_DAO::singleValueQuery($sql, $sqlParams);

    return $paroisse ?? 'Erreur : paroisse non trouvée';
  }
}