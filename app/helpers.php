<?php
function e($v): string {return htmlspecialchars((string)$v, ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8');}
function q(string $sql,array $p=[]): PDOStatement {global $db; $s=$db->prepare($sql); $s->execute($p); return $s;}
function rows($sql,$p=[]): array {return q($sql,$p)->fetchAll();}
function one($sql,$p=[]){return q($sql,$p)->fetch();}
function val($sql,$p=[]){return q($sql,$p)->fetchColumn();}
function getv($k,$default=''){return is_string($_GET[$k]??null)?trim($_GET[$k]):$default;}
function postv($k){return is_string($_POST[$k]??null)?trim($_POST[$k]):'';}
function linkto($p,$params=[]){return 'index.php?'.http_build_query(['page'=>$p]+$params);}
function go($p,$params=[]){header('Location: '.linkto($p,$params));exit;}
function flash($type,$msg){$_SESSION['flash']=[$type,$msg];}
function csrf(){return '<input type="hidden" name="csrf" value="'.e($_SESSION['csrf']).'">';}
function fmt($v){return $v===null||$v===false?'–':number_format((float)$v,2,',','.');}
function grade($v){return $v===null?'–':($v>=80?'A':($v>=70?'B':($v>=55?'C':($v>=40?'D':'E'))));}
function semesterList(){return array_values(array_unique(array_merge([SEMESTER_AKTIF],array_column(rows('SELECT DISTINCT semester FROM krs ORDER BY semester DESC'),'semester'))));}
function options($values,$selected){foreach($values as $value=>$label) echo '<option value="'.e($value).'"'.((string)$value===(string)$selected?' selected':'').'>'.e($label).'</option>';}
function semoptions($selected){$s=semesterList();if($selected!==''&&!in_array($selected,$s,true))$s[]=$selected; options(array_combine($s,$s),$selected);}
function pagination(array $data,string $key='p'):array{$page=max(1,(int)getv($key,'1'));$max=max(1,(int)ceil(count($data)/10));$page=min($page,$max);return [array_slice($data,($page-1)*10,10),$page,$max,count($data)];}
function pager($page,$max,$total,$key='p'){echo '<div class="pager"><span>'.e($total).' data</span>';for($i=1;$i<=$max;$i++){ $a=$_GET;$a[$key]=$i;echo '<a class="'.($i===$page?'current':'').'" href="?'.e(http_build_query($a)).'">'.$i.'</a>';}echo '</div>';}
function heading($title,$subtitle=''){echo '<div class="heading"><div><div class="eyebrow">PORTAL AKADEMIK / KELOMPOK 06</div><h1>'.e($title).'</h1><p>'.e($subtitle).'</p></div></div>';}
function tableout($headers,$data,$keys,$empty='Tidak ada data.') {echo '<div class="tablewrap"><table><thead><tr>';foreach($headers as $h)echo '<th>'.e($h).'</th>';echo '</tr></thead><tbody>';foreach($data as $r){echo '<tr>';foreach($keys as $k)echo '<td>'.e($r[$k]??'–').'</td>';echo '</tr>';}if(!$data)echo '<tr><td colspan="'.count($headers).'" class="muted">'.e($empty).'</td></tr>';echo '</tbody></table></div>';}
function chart($data,$name,$value,$max=null){$max=$max??max([1,...array_map(fn($r)=>(float)$r[$value],$data)]);echo '<div class="chart">';foreach($data as $r){$v=$r[$value];echo '<div class="barlabel"><span>'.e($r[$name]).'</span><strong>'.e($v===null?'–':$v).'</strong></div><div class="track"><div style="width:'.min(100,max(0,100*(float)$v/$max)).'%"></div></div>';}if(!$data)echo '<p class="muted">Belum ada data.</p>';echo '</div>';}
function validSemester($s){if($s===''||strlen($s)>30)throw new DomainException('Semester wajib diisi (maksimal 30 karakter).');}
function searchFilter($r,$s){return $s===''||stripos(implode(' ',array_map(fn($v)=>(string)$v,$r)),$s)!==false;}
