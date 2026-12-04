import { useEffect, useState } from 'react';
import { Button } from '../components/Button.jsx';
import { Field } from '../components/Field.jsx';
import { Alert } from '../components/Alert.jsx';
import { createSneaker, getBrands } from '../services/api.js';
export function AddSneakerPage() {
    const [form,setForm] = useState({name:'',brand_id:'',price:'',image_url:''});
    const [brands,setBrands] = useState([]);
    const [errors,setErrors] = useState({});
    const [message,setMessage] = useState('');
    const [success,setSuccess] = useState(false);
    const [busy,setBusy] = useState(false);
    useEffect(()=>{const c=new AbortController();getBrands({signal:c.signal}).then(setBrands).catch(e=>{if(e.name!=='AbortError')setMessage('Не вдалося отримати бренди');});return()=>c.abort();},[]);
    const change=key=>value=>{setForm(old=>({...old,[key]:value}));setErrors(old=>({...old,[key]:''}));};
    async function submit(e){e.preventDefault();setBusy(true);setErrors({});setMessage('');setSuccess(false);try{const item=await createSneaker(form);setMessage('Товар додано. ID: '+item.id);setSuccess(true);setForm({name:'',brand_id:'',price:'',image_url:''});}catch(error){setErrors(error.fields??{});setMessage(error.userMessage||'Не вдалося додати товар');}finally{setBusy(false);}}
    return <section className="page page--narrow"><h1>Додавання товару</h1>
        {message&&<Alert variant={success?'success':'error'}>{message}</Alert>}
        <form className="feedback__form" onSubmit={submit} noValidate>
            <Field label="Назва" name="name" value={form.name} onChange={change('name')} error={errors.name}/>
            <div className="field"><label className="field__label" htmlFor="brand_id">Бренд</label><select className="field__input" id="brand_id" value={form.brand_id} onChange={e=>change('brand_id')(e.target.value)}><option value="">Оберіть бренд</option>{brands.map(b=><option key={b.id} value={b.id}>{b.name}</option>)}</select><span className="field__error">{errors.brand_id}</span></div>
            <Field label="Ціна, грн" name="price" value={form.price} onChange={change('price')} error={errors.price}/>
            <Field label="URL зображення" name="image_url" value={form.image_url} onChange={change('image_url')} error={errors.image_url}/>
            <Button type="submit" disabled={busy}>Додати товар</Button>
        </form></section>;
}
