import { useEffect, useState } from 'react';

export function useFetch(loader, id) {
    const [requestKey, setRequestKey] = useState({ loader, id });
    const [data, setData] = useState(null);
    const [status, setStatus] = useState('loading');
    const [error, setError] = useState(null);

    useEffect(() => {
        const controller = new AbortController();
        setRequestKey({ loader, id });
        setStatus('loading');
        setData(null);
        setError(null);

        (async () => {
            try {
                const result = await loader({ signal: controller.signal }, id);
                if (controller.signal.aborted) return;
                setData(result);
                setStatus('success');
            } catch (e) {
                if (e.name === 'AbortError' || controller.signal.aborted) return;
                setError(e);
                setStatus('error');
            }
        })();

        return () => controller.abort();
    }, [loader, id]);

    if (requestKey.loader !== loader || requestKey.id !== id) {
        return { data: null, status: 'loading', error: null };
    }
    return { data, status, error };
}
