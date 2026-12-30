class ItemCard extends HTMLElement{
 set item(value){this._item=value;this.render()}
 connectedCallback(){if(this._item)this.render()}
 render(){const i=this._item;if(!i)return;this.innerHTML=`<article class="item"><span class="tag">${i.type==='lost'?'BARANG HILANG':'BARANG DITEMUKAN'}</span><h3></h3><p class="muted"></p><p></p><small class="muted"></small><div class="item-actions"></div></article>`;
 this.querySelector('h3').textContent=i.title;this.querySelectorAll('p')[0].textContent=i.category_name+' · '+i.location;this.querySelectorAll('p')[1].textContent=i.description;this.querySelector('small').textContent='Pelapor: '+i.owner_name;
 if(Number(i.user_id)===Number(window.andromedaUser?.id)){const box=this.querySelector('.item-actions');const edit=document.createElement('button');edit.textContent='Edit';edit.onclick=()=>this.dispatchEvent(new CustomEvent('edit-item',{detail:i,bubbles:true}));const del=document.createElement('button');del.textContent='Hapus';del.onclick=()=>this.dispatchEvent(new CustomEvent('delete-item',{detail:i,bubbles:true}));box.append(edit,del)}
 }}
customElements.define('item-card',ItemCard);
