const API=window.ANDROMEDA_API_BASE || '../api';
export function token(){return sessionStorage.getItem('andromeda_token')}
export async function request(path,{method='GET',data=null,auth=true}={}){
 const headers={'Content-Type':'application/json'}; if(auth&&token())headers.Authorization=`Bearer ${token()}`;
 const response=await fetch(`${API}/${path}`,{method,headers,body:data?JSON.stringify(data):undefined});
 let payload={};try{payload=await response.json()}catch{}
 if(!response.ok){const e=new Error(payload.error||`HTTP ${response.status}`);e.status=response.status;throw e}
 return payload;
}
